<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous">
    </script>

    <style type="text/css">
        /* display flex class for flex property */

        .start-flex {
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .center-flex {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .end-flex {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .end-justify-flex {
            display: flex;
            align-items: flex-end;
            justify-content: flex-end;
        }

        /* Customize website's scrollbar like Mac OS
        Not supports in Firefox and IE */

        /* total width */
        ::-webkit-scrollbar,
        .dataTables_scrollBody::-webkit-scrollbar {
            background-color: #fff;
            width: 10px;
            height: 10px;
        }

        /* background of the scrollbar except button or resizer */
        ::-webkit-scrollbar-track,
        .dataTables_scrollBody::-webkit-scrollbar-track {
            background-color: #fff
        }

        ::-webkit-scrollbar-track:hover,
        .dataTables_scrollBody::-webkit-scrollbar-track:hover {
            background-color: #f4f4f4
        }

        /* scrollbar itself */
        ::-webkit-scrollbar-thumb,
        .dataTables_scrollBody::-webkit-scrollbar-thumb {
            background-color: #babac0;
            border-radius: 16px;
            border: 3px solid #fff
        }

        ::-webkit-scrollbar-thumb:hover,
        .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
            background-color: #a0a0a5;
            border: 2px solid #f4f4f4
        }

        /* set button(top and bottom of the scrollbar) */
        ::-webkit-scrollbar-button,
        .dataTables_scrollBody::-webkit-scrollbar-button {
            display: none
        }

        /* .custom-btngrp (Button Group contians span + icon) */

        .custom-btngrp .btn {
            margin-right: 8px;
            border-radius: 2px !important;
        }

        .custom-btngrp .btn:hover {
            box-shadow: 0px 0px 2px 0px rgba(58, 59, 69, .15);
        }

        .custom-btngrp .btn i {
            display: block;
            font-size: small;
        }

        @media (min-width: 576px) {
            .custom-btngrp .btn i {
                display: none !important;
            }
        }

        .custom-btngrp span {
            display: none;
        }

        @media (min-width: 576px) {
            .custom-btngrp .btn span {
                display: block;
                white-space: nowrap;
            }
        }

        @media (min-width: 1200px) {
            .img-fluid {
                width: 90%;
            }
        }

        .custom-btngrp .fas.fa-ellipsis-h {
            display: block !important;
        }

        .btn-theme {
            color: #fff !important;
            background-color: #F65F34;
            border-color: #F65F34;
        }

        .opps-at-time {
            color: #354b8d;
            font-size: 12px;
            font-family: nunito;
        }
    </style>
</head>

<body>
    <div class="card shadow" style="margin: 20px;border: none;height: calc(100vh - 40px);">
        <div class="card-body" style="overflow: auto;">
            <div class="row mx-0">
                <div class="col-md-4 start-flex">
                    <div class="row">
                        <div class="col-12">
                            <div></div>
                            <div></div>
                        </div>
                        <div class="col-12">
                            <span class="text-danger"
                                style="font-size: 60px;font-weight: 900;letter-spacing: 0.8px;">Oops !</span>
                        </div>
                        <div class="col-12">
                            <span class="text-secondary"
                                style="font-size: 32px;font-weight: 900;letter-spacing: 0.8px;">
                                Something went wrong</span>
                        </div>
                        <div class="col-12 mt-2">
                            <span>We're having issues loading this page.</span>
                        </div>
                        <div class="col-12 mt-2">
                            @php
                                $previousTimeZone = date_default_timezone_get();
                                date_default_timezone_set('Asia/Kolkata');
                                $currentDateTimeIST = date('Y-m-d H:i:s');
                                date_default_timezone_set($previousTimeZone);
                            @endphp
                            <span class="opps-at-time">Error occurred At: {{ $currentDateTimeIST }}</span>
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="btn-group custom-btngrp" role="group">
                                <a href="javascript:void(0)" id="go-previous-page" class="btn btn-sm btn-theme"
                                    title="Click to open previous page">
                                    <i class="fa fa-paper-plane"></i>
                                    <span>Go To Previous Page</span>
                                </a>
                                <a href="javascript:void(0)" id="reload-page" class="btn btn-sm btn-theme"
                                    title="Click to refresh page">
                                    <i class="fa fa-paper-plane"></i>
                                    <span>Refresh Page</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 center-flex">
                    <img class="img-fluid" src="/images/500-server-error.jpg" />
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#go-previous-page").on("click", function() {
                window.history.back();
            });

            $("#reload-page").on("click", function() {
                window.location.reload();
            });
        });
    </script>
</body>

</html>

