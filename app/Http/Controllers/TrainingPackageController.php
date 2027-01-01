<?php

namespace App\Http\Controllers;

use App\Auth\EffectiveRole;
use App\Auth\Role;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TrainingPackageController
{
    private function owner(Request $request): void
    {
        abort_unless(EffectiveRole::role($request->user()) === Role::BusinessOwner && $request->user()->can('packages.manage') && $request->user()->can('packages.pricing.manage'), 403);
    }

    public function index(Request $request)
    {
        $filters = $request->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:active,inactive','transmission'=>'nullable|in:manual,automatic,both,none']);
        $query = DB::table('training_packages');
        if (EffectiveRole::role($request->user()) !== Role::BusinessOwner) $query->where('is_active', true);
        $total = (clone $query)->count();
        $active = (clone $query)->where('is_active',true)->count();
        if (($search = trim($filters['q'] ?? '')) !== '') $query->where(fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($search).'%'])->orWhereRaw('LOWER(code) LIKE ?', ['%'.mb_strtolower($search).'%']));
        if ($status = $filters['status'] ?? null) $query->where('is_active', $status === 'active');
        if ($transmission = $filters['transmission'] ?? null) $transmission === 'none' ? $query->whereNull('transmission') : $query->where('transmission',$transmission);
        $packages = $query->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();
        return view('packages.index', compact('packages','total','active'));
    }
    public function create(Request $request) { $this->owner($request); return view('packages.form',['package'=>null]); }
    public function edit(Request $request, int $package) { $this->owner($request); $row=DB::table('training_packages')->find($package); abort_unless($row,404); return view('packages.form',['package'=>$row]); }
    public function store(Request $request) { return $this->save($request,null); }
    public function update(Request $request,int $package) { return $this->save($request,$package); }

    private function save(Request $request, ?int $id)
    {
        $this->owner($request);
        $request->merge(['code'=>strtoupper(trim((string)$request->input('code')))]);
        $data = $request->validate([
            'name'=>'required|string|max:255', 'code'=>['required','string','max:32','regex:/^[A-Z0-9_-]+$/',Rule::unique('training_packages','code')->ignore($id)],
            'description'=>'nullable|string|max:2000', 'type'=>'required|in:standard,private,service', 'requires_training_log'=>'required|boolean',
            'duration'=>'nullable|integer|min:1|max:100000', 'duration_unit'=>'nullable|in:hours,days,weeks,months,contacts',
            'transmission'=>'nullable|in:manual,automatic,both', 'lesson_count'=>'nullable|integer|min:1|max:100000',
            'price'=>'required|numeric|decimal:0,2|min:0|max:9999999999.99', 'max_discount_percentage'=>'required|numeric|decimal:0,2|min:0|max:100',
            'minimum_deposit'=>'required|numeric|decimal:0,2|min:0|lte:price', 'allows_instalments'=>'required|boolean','is_active'=>'required|boolean',
        ]);
        foreach (['duration','duration_unit','transmission','lesson_count','description'] as $key) $data[$key] ??= null;
        if ($data['type'] === 'service' && $data['requires_training_log']) throw ValidationException::withMessages(['requires_training_log'=>'Non-training services cannot require a training log.']);
        if ($data['type'] !== 'service' && !$data['duration']) throw ValidationException::withMessages(['duration'=>'Training packages require a duration.']);
        if (($data['duration'] === null) !== ($data['duration_unit'] === null)) throw ValidationException::withMessages(['duration_unit'=>'Provide both duration and unit, or neither.']);
        if ($data['requires_training_log'] && !$data['transmission']) throw ValidationException::withMessages(['transmission'=>'Select a transmission for logged training.']);
        if (!$data['requires_training_log']) { $data['transmission']=null; $data['lesson_count']=null; }
        DB::transaction(function () use ($request,$id,$data) {
            $before = $id ? DB::table('training_packages')->lockForUpdate()->find($id) : null;
            abort_if($id && !$before,404);
            if (!preg_match('/^[A-Z]{3}$/', (string)config('dsms.currency')) || DB::table('training_packages')->where('currency','!=',config('dsms.currency'))->exists()) throw ValidationException::withMessages(['price'=>'Installation currency differs from stored package currency. Restore the original configuration.']);
            $values = $data + ['currency'=>config('dsms.currency'),'updated_at'=>now()];
            if ($id) DB::table('training_packages')->where('id',$id)->update($values);
            else $id = DB::table('training_packages')->insertGetId($values+['created_at'=>now()]);
            Audit::account($request->user(),Role::BusinessOwner,$before?'package.updated':'package.created',$request->user(),['package_id'=>$id,'currency'=>config('dsms.currency'),'before'=>$before,'after'=>$data]);
        });
        return redirect()->route('business.packages.index')->with('status','Package saved.');
    }
}
