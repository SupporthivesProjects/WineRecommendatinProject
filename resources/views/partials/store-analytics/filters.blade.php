                    @php
                        $currentRange = request('range', 'all');
                        // Extra values the filter links must keep, e.g. the selected store
                        $filterParams = $filterParams ?? [];
                        $filterQuery = $filterParams ? http_build_query($filterParams).'&' : '';
                    @endphp
                    <div class="analytics-filters mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=all"
                                class="btn btn-sm {{ $currentRange == 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                                All Time
                            </a>

                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=today"
                                class="btn btn-sm {{ $currentRange == 'today' ? 'btn-primary' : 'btn-outline-primary' }}">
                                Today
                            </a>

                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=7days"
                                class="btn btn-sm {{ $currentRange == '7days' ? 'btn-primary' : 'btn-outline-primary' }}">
                                7 Days
                            </a>

                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=30days"
                                class="btn btn-sm {{ $currentRange == '30days' ? 'btn-primary' : 'btn-outline-primary' }}">
                                30 Days
                            </a>

                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=month"
                                class="btn btn-sm {{ $currentRange == 'month' ? 'btn-primary' : 'btn-outline-primary' }}">
                                Month
                            </a>

                            <a href="{{ request()->url() }}?{{ $filterQuery }}range=year"
                                class="btn btn-sm {{ $currentRange == 'year' ? 'btn-primary' : 'btn-outline-primary' }}">
                                Year
                            </a>

                            <button
                                class="btn btn-sm {{ $currentRange == 'custom' ? 'btn-primary' : 'btn-outline-secondary' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#customRangeFilter">
                                Custom Range
                            </button>
                        </div>

                        <a href="{{ $exportUrl }}" class="btn btn-success">
                            Download Excel
                        </a>

                    </div>
                    <div class="collapse my-3" id="customRangeFilter">
                        <form method="GET" action="{{ request()->url() }}">
                            <input type="hidden" name="range" value="custom">
                            @foreach ($filterParams as $name => $value)
                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                            @endforeach
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">
                                        From Date
                                    </label>
                                    <input
                                        type="date"
                                        name="from"
                                        class="form-control"
                                        value="{{ request('from') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">
                                        To Date
                                    </label>
                                    <input
                                        type="date"
                                        name="to"
                                        class="form-control"
                                        value="{{ request('to') }}">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button
                                        type="submit"
                                        class="btn btn-primary">
                                        Apply Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

