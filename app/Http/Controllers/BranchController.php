<?php
namespace App\Http\Controllers;

use App\Auth\EffectiveRole;
use App\Auth\Role;
use App\Models\User;
use App\Support\Branches;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BranchController
{
    private function owner(Request $r): void { abort_unless(EffectiveRole::role($r->user()) === Role::BusinessOwner, 403); }
    private function staff() { return User::query()->whereHas('roles', fn($q) => $q->whereIn('name',['manager','sales','accounts'])->where('guard_name','web'))->whereDoesntHave('roles', fn($q) => $q->whereNotIn('name',['manager','sales','accounts'])->orWhere('guard_name','!=','web')); }
    public function index(Request $r)
    {
        $this->owner($r);
        $f=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:active,inactive']);
        $q=DB::table('branches')->select('branches.*')->selectSub(DB::table('branch_user')->selectRaw('count(*)')->whereColumn('branch_id','branches.id'),'staff_count');
        if (($s=trim($f['q']??'')) !== '') $q->where(fn($q)=>$q->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($s).'%'])->orWhereRaw('LOWER(code) LIKE ?', ['%'.mb_strtolower($s).'%']));
        if ($s=$f['status']??null) $q->where('is_active',$s==='active');
        $branches=$q->orderByDesc('is_primary')->orderBy('name')->paginate(20)->withQueryString();
        $total=DB::table('branches')->count(); $active=DB::table('branches')->where('is_active',true)->count();
        return view('branches.index',compact('branches','total','active'));
    }
    public function create(Request $r) { $this->owner($r); return view('branches.form',['branch'=>null,'staff'=>$this->staff()->orderBy('name')->get(),'assigned'=>[]]); }
    public function edit(Request $r,int $branch) { $this->owner($r); $b=DB::table('branches')->find($branch); abort_unless($b,404); return view('branches.form',['branch'=>$b,'staff'=>$this->staff()->orderBy('name')->get(),'assigned'=>DB::table('branch_user')->where('branch_id',$branch)->pluck('user_id')->all()]); }
    public function store(Request $r) { return $this->save($r,null); }
    public function update(Request $r,int $branch) { return $this->save($r,$branch); }
    private function save(Request $r,?int $id)
    {
        $this->owner($r); $r->merge(['code'=>strtoupper(trim((string)$r->input('code')))]);
        $data=$r->validate(['name'=>'required|string|max:255','code'=>['required','string','max:32','regex:/^[A-Z0-9_-]+$/',Rule::unique('branches','code')->ignore($id)],'address'=>'nullable|string|max:2000','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:255','is_active'=>'required|boolean','is_primary'=>'required|boolean','staff'=>'nullable|array','staff.*'=>'integer|distinct']);
        $staff=$data['staff']??[]; unset($data['staff']);
        DB::transaction(function() use($r,$id,$data,$staff){
            $rows=DB::table('branches')->orderBy('id')->lockForUpdate()->get();
            $before=$id ? $rows->firstWhere('id',$id) : null; abort_if($id && !$before,404);
            if ($data['is_primary'] && !$data['is_active']) throw ValidationException::withMessages(['is_primary'=>'Primary branch must be active.']);
            if ($before?->is_primary && !$data['is_primary']) throw ValidationException::withMessages(['is_primary'=>'Designate another active branch as primary first.']);
            if (!$data['is_active'] && $rows->where('is_active',true)->where('id','!=',$id)->isEmpty()) throw ValidationException::withMessages(['is_active'=>'At least one branch must remain active.']);
            if ($this->staff()->whereIn('id',$staff)->count()!==count($staff)) throw ValidationException::withMessages(['staff'=>'Invalid staff assignment.']);
            if ($data['is_primary']) DB::table('branches')->where('is_primary',true)->update(['is_primary'=>false,'updated_at'=>now()]);
            $values=$data+['updated_at'=>now()];
            if ($id) DB::table('branches')->where('id',$id)->update($values); else $id=DB::table('branches')->insertGetId($values+['created_at'=>now()]);
            $oldStaff=DB::table('branch_user')->where('branch_id',$id)->pluck('user_id')->all();
            DB::table('branch_user')->where('branch_id',$id)->delete();
            foreach($staff as $uid) DB::table('branch_user')->insert(['branch_id'=>$id,'user_id'=>$uid]);
            Audit::account($r->user(),Role::BusinessOwner,$before?'branch.updated':'branch.created',$r->user(),['branch_id'=>$id,'before'=>$before,'after'=>$data,'previous_staff'=>$oldStaff,'staff'=>$staff]);
        });
        return redirect()->route('business.branches.index')->with('status','Branch saved.');
    }
    public function select(Request $r)
    {
        $data=$r->validate(['branch_id'=>'required|integer']);
        abort_unless(Branches::available($r->user())->where('id',$data['branch_id'])->exists(),403);
        $r->session()->put(Branches::KEY,(int)$data['branch_id']);
        return redirect()->route('business.home');
    }
}
