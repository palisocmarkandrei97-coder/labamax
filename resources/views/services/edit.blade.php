


<h3>Edit Service</h3>

@if ($errors->any())
    <div>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('services.update', $service) }}" method="POST" id="editServiceForm">
    @csrf
    @method('PUT')
</style>

<style>
/* Scoped simple-professional styles for service edit fragment */
.service-edit-fragment { max-width:720px; margin:12px auto; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; color:#0f172a; }
.service-edit-card { background:#ffffff; border:1px solid #e6eef7; border-radius:10px; padding:18px; box-shadow:0 6px 20px rgba(2,6,23,0.06); }
.service-edit-card h3 { margin-top:0; margin-bottom:10px; font-size:18px; }
.form-row { display:flex; gap:12px; flex-wrap:wrap; }
.form-group { flex:1 1 280px; display:flex; flex-direction:column; margin-bottom:12px; }
.form-group label { font-weight:600; margin-bottom:6px; font-size:0.95rem; }
.form-control { padding:9px 10px; border:1px solid #d6e6fb; border-radius:8px; font-size:0.95rem; background:#fff; color:#0f172a; }
.form-control:focus { outline:none; box-shadow:0 0 0 3px rgba(37,99,235,0.08); border-color:#2563eb; }
.textarea { min-height:84px; }
.inventory-list { margin:6px 0 12px 18px; color:#334155; }
.help { font-size:0.85rem; color:#64748b; }
.errors { background:#fff5f5; border:1px solid #fecaca; color:#b91c1c; padding:10px; border-radius:6px; margin-bottom:12px; }
.actions { display:flex; gap:8px; justify-content:flex-end; margin-top:8px; }
.btn-ghost { background:transparent; color:#0f172a; border:1px solid #e6eef7; }
@media (max-width:520px) { .form-row { flex-direction:column; } .form-group { flex:1 1 auto; } }
</style>

<div class="service-edit-fragment">
    <div class="service-edit-card">
        <h3>Edit Service</h3>

        @if ($errors->any())
            <div class="errors">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('services.update', $service) }}" method="POST" id="editServiceForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="branch_tab" value="{{ request()->query('branch_tab', request()->old('branch_tab', $service->branch_id)) }}">

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Service Name</label>
                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $service->name) }}" required>
                    @error('name') <div class="help">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="max-width:220px;">
                    <label for="price">Price (₱)</label>
                    <input id="price" name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $service->price) }}" required>
                    @error('price') <div class="help">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="branch_id">Branch</label>
                    <select id="branch_id" name="branch_id" class="form-control">
                        <option value="">Select Branch</option>
                        @if (auth()->user()->role === 'admin')
                            <option value="all" @selected(old('branch_id', $service->branch_id) == 'all')>All Branches</option>
                        @endif
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $service->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="help">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control textarea">{{ old('description', $service->description) }}</textarea>
                @error('description') <div class="help">{{ $message }}</div> @enderror
            </div>

            @if($service->inventoryItems->count())
                <div class="form-group">
                    <label>Inventory Items (read-only)</label>
                    <ul class="inventory-list">
                        @foreach($service->inventoryItems as $it)
                            <li>{{ $it->name }} — {{ $it->pivot->quantity }} {{ $it->pivot->unit }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </form>
    </div>
</div>
</form>

