@php($advisory = $advisory ?? null)
<div class="grid grid-2">
<div class="field"><label>Title</label><input name="title" value="{{ old('title',$advisory->title ?? '') }}" required></div>
<div class="field"><label>Crop</label><select name="crop_id"><option value="">General</option>@foreach($crops as $crop)<option value="{{ $crop->id }}" @selected(old('crop_id',$advisory->crop_id ?? '')==$crop->id)>{{ $crop->name }}</option>@endforeach</select></div>
<div class="field"><label>Category</label><select name="category">@foreach(['Crop','Weather','Pest','Irrigation','Market'] as $v)<option @selected(old('category',$advisory->category ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Priority</label><select name="priority">@foreach(['Low','Moderate','High','Severe'] as $v)<option @selected(old('priority',$advisory->priority ?? '')===$v)>{{ $v }}</option>@endforeach</select></div>
<div class="field"><label>Valid until</label><input type="date" name="valid_until" value="{{ old('valid_until', optional($advisory->valid_until ?? null)->format('Y-m-d')) }}"></div>
<div class="field"><label>Status</label><select name="status">@foreach(['Active','Closed'] as $v)<option @selected(old('status',$advisory->status ?? 'Active')===$v)>{{ $v }}</option>@endforeach</select></div>
</div><div class="field"><label>Message</label><textarea name="message" required>{{ old('message',$advisory->message ?? '') }}</textarea></div><div class="field"><label>Action steps</label><textarea name="action_steps" required>{{ old('action_steps',$advisory->action_steps ?? '') }}</textarea></div>
