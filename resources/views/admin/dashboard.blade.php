@extends('admin.partials.master')
@section('admin_content')
    <style>
        .card-body {
            background: #272e48;
        }

        .text-muted {
            color: #fff !important;
        }

        h3 {
            color: #fff;
        }
    </style>
    <section id="dashboard-ecommerce">
        <div class="row">
            <div class="col-xl-12 col-12 dashboard-users">
                <div class="row  ">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-user font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Users</div>
                                            <h3 class="mb-0">{{\App\Models\User::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4 col-12 dashboard-users-success">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-success mx-auto mb-50">
                                                <i class="bx bx-briefcase-alt font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Total Purchase</div>
                                            <h3 class="mb-0">{{\App\Models\Purchase::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4 col-12 dashboard-users-success">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-success mx-auto mb-50">
                                                <i class="bx bx-briefcase-alt font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Total Checkin</div>
                                            <h3 class="mb-0">{{\App\Models\Checkin::get()->count()}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-shopping-bag font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Active Bonus</div>
                                            <?php
                                            $b = \App\Models\Bonus::where('status', 'active')->first();
                                            ?>
                                            <h3 class="mb-0"
                                                style="font-size: 13px !important;">{{$b ? $b->bonus_name : 'Bonus not Available'}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-shopping-bag font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Already Use Bonus</div>
                                            <?php
                                            $b_c = \App\Models\Bonus::where('status', 'active')->first();
                                            ?>
                                            <h3 class="mb-0" style="font-size: 13px !important;">{{$b_c ? $b_c->counter : 'N/A'}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Approved Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'approved')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Pending Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'pending')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Rejected Withdraw</div>
                                            <h3 class="mb-0">{{price(\App\Models\Withdrawal::where('status', 'rejected')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Approved Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'approved')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Pending Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'pending')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 dashboard-users-danger">
                                <div class="card text-center">
                                    <div class="card-content">
                                        <div class="card-body py-1">
                                            <div
                                                class="badge-circle badge-circle-lg badge-circle-light-danger mx-auto mb-50">
                                                <i class="bx bx-circle font-medium-5"></i>
                                            </div>
                                            <div class="text-muted line-ellipsis">Rejected Deposit</div>
                                            <h3 class="mb-0">{{price(\App\Models\Deposit::where('status', 'rejected')->get()->sum('amount'))}}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
<!-- Profelar: Popup Section ONLY -->
<style>
  .pt-overlay{
    position:fixed; inset:0; z-index:9999; display:none;
    align-items:center; justify-content:center; padding:16px;
    background:rgba(0,0,0,.6);
  }
  .pt-overlay.active{ display:flex; }

  .pt-card{
    position:relative; width:min(520px,96vw);
    border-radius:22px; padding:24px 22px 22px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.2);
    color:#fff; box-shadow:0 20px 60px rgba(0,0,0,.35);
    backdrop-filter: blur(14px) saturate(140%);
    -webkit-backdrop-filter: blur(14px) saturate(140%);
  }
  .pt-close{
    position:absolute; top:10px; right:10px; width:38px; height:38px;
    border-radius:12px; border:1px solid rgba(255,255,255,.25);
    background:rgba(255,255,255,.12); color:#fff; cursor:pointer;
    display:grid; place-items:center; font-size:22px; line-height:1;
    transition:transform .15s ease, background .2s ease;
  }
  .pt-close:hover{ background:rgba(255,255,255,.2); transform:rotate(90deg); }

  .pt-badge{
    display:inline-block; font-size:12px; letter-spacing:.3px;
    padding:6px 10px; border-radius:999px; margin-bottom:10px;
    background:rgba(59,130,246,.18); border:1px solid rgba(59,130,246,.35);
    color:#eaf1ff;
  }
  .pt-title{ font-size:24px; font-weight:800; margin:6px 0 8px; }
  .pt-sub{ font-size:14px; opacity:.92; margin-bottom:16px; }

  .pt-actions{ display:grid; gap:10px; grid-template-columns:1fr; }
  .pt-btn{
    display:inline-flex; align-items:center; justify-content:center;
    padding:13px 16px; border-radius:14px; font-weight:800; text-decoration:none;
    background:#a7f3d0; color:#052e22; border:1px solid #6ee7b7;
    box-shadow:0 10px 26px rgba(167,243,208,.28);
    transition:transform .12s ease, box-shadow .2s ease;
  }
  .pt-btn:hover{ transform:translateY(-1px); box-shadow:0 14px 30px rgba(167,243,208,.34); }

  .pt-small{ font-size:12px; opacity:.8; margin-top:8px; }
</style>

<div id="profelar-popup" class="pt-overlay active" role="dialog" aria-modal="true" aria-labelledby="pt-title">
  <div class="pt-card" role="document">
    <button class="pt-close" aria-label="Close popup" type="button">&times;</button>

    <span class="pt-badge">Welcome</span>
    <div id="pt-title" class="pt-title">This Website Developed by Profelar Technology</div>
    <div class="pt-sub">Want to make a new website? Get a fast, modern and responsive site from Profelar Technology.</div>

    <div class="pt-actions">
      <a class="pt-btn" href="https://profelar.com" target="_blank" rel="noopener">ORDER NOW</a>
    </div>

    <div class="pt-small">Visit us: profelar.com</div>
  </div>
</div>

<script>
  // close on X or background click
  (function(){
    const overlay = document.getElementById('profelar-popup');
    const closeBtn = overlay.querySelector('.pt-close');
    function close(){ overlay.classList.remove('active'); }
    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', (e)=>{ if(e.target===overlay) close(); });
  })();
  // to open later: document.getElementById('profelar-popup').classList.add('active');
</script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
