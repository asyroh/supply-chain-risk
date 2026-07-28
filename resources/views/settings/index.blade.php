@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">
            ⚙ System Settings
        </h4>
    </div>

    <div class="card-body">

        <form>

            <div class="mb-3">
                <label class="form-label">Application Name</label>
                <input
                    type="text"
                    class="form-control"
                    value="Global Supply Chain Risk Intelligence Platform">
            </div>

            <div class="mb-3">
                <label class="form-label">Administrator</label>
                <input
                    type="text"
                    class="form-control"
                    value="Administrator">
            </div>

            <div class="mb-3">
                <label class="form-label">Timezone</label>

                <select class="form-select">

                    <option>Asia/Jakarta</option>

                    <option>UTC</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Theme</label>

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio"
                        checked>

                    <label class="form-check-label">

                        Light

                    </label>

                </div>

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="radio">

                    <label class="form-check-label">

                        Dark

                    </label>

                </div>

            </div>

            <button class="btn btn-primary">

                Save Settings

            </button>

        </form>

    </div>

</div>

@endsection