<div class="content-wrapper">
    <div class="container">
        
        <div class="card-custom">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Pengaturan Website</h2>
            </div>
            
            <div style="padding: 24px;">
                
                @if(session('success'))
                    <div class="alert alert-success" style="margin-bottom: 20px; padding: 15px; background: #d1fae5; color: #065f46; border-radius: 6px;">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/settings/update" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        
                        <!-- Col 1 -->
                        <div>
                            @foreach($settings as $setting)
                                @if($loop->iteration % 2 != 0)
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="font-weight: 600; text-transform: capitalize;">{{ str_replace('_', ' ', $setting->key) }}</label>
                                        
                                        @if($setting->type == 'text')
                                            <input type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}" required>
                                        @elseif($setting->type == 'textarea')
                                            <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3" required>{{ $setting->value }}</textarea>
                                        @elseif($setting->type == 'image')
                                            <div style="margin-top: 5px;">
                                                @if($setting->value)
                                                    <img src="{{ asset('storage/' . $setting->value) }}" alt="Preview" style="max-height: 50px; margin-bottom: 10px; display: block;">
                                                @endif
                                                <input type="file" name="settings[{{ $setting->key }}]" class="form-control">
                                                <small class="text-muted">Upload gambar baru untuk mengganti.</small>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <!-- Col 2 -->
                        <div>
                            @foreach($settings as $setting)
                                @if($loop->iteration % 2 == 0)
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="font-weight: 600; text-transform: capitalize;">{{ str_replace('_', ' ', $setting->key) }}</label>
                                         @if($setting->type == 'text')
                                            <input type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ $setting->value }}" required>
                                        @elseif($setting->type == 'textarea')
                                            <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3" required>{{ $setting->value }}</textarea>
                                        @elseif($setting->type == 'image')
                                            <div style="margin-top: 5px;">
                                                 @if($setting->value)
                                                    <img src="{{ asset('storage/' . $setting->value) }}" alt="Preview" style="max-height: 50px; margin-bottom: 10px; display: block;">
                                                @endif
                                                <input type="file" name="settings[{{ $setting->key }}]" class="form-control">
                                                <small class="text-muted">Upload gambar baru untuk mengganti.</small>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>

                    </div>

                    <div style="margin-top: 24px; text-align: right; border-top: 1px solid #eee; padding-top: 20px;">
                        <button type="submit" class="btn-custom btn-primary-custom" style="padding: 10px 24px;">
                            Simpan Pengaturan
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
