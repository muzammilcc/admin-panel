<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/images/sugamicon.png">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Reset Password</title>
</head>
@php
    $currentUrl = url()->full();
@endphp

<body>
    <div class="flex justify-center w-auto" style="position: absolute;left: 26%;width: 50%">
        <div id="notification" class="flex bg-red-100 border border-red-400 text-red-700 px-3 py-1 rounded-full relative m-7 w-auto hidden"
            role="alert">
            <span id="" class="block sm:inline " >Password Reset has been Failed.</span>
            <span >
                <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 20 20">
                    <title>Close</title>
                    <path
                        d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z" />
                </svg>
            </span>
        </div>
    </div>
    <div class="bg-white flex items-center justify-center h-screen">
        <div class="bg-white p-8 rounded shadow-lg border w-96">
            <h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>
            <form action="{{ route('reset-password') }}" method="POST" id="resetPasswordForm">
                @csrf
                <div class="mb-4 relative">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password"
                        class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        placeholder="Sugam@123">
                    <span toggle="#password"
                        class="fa fa-fw fa-eye field-icon toggle-password absolute py-2 cursor-pointer"
                        style="right: 10px;"></span>
                </div>
                <div class="mb-4 relative">
                    <label for="confirm_password" class="block text-gray-700 text-sm font-bold mb-2">Confirm
                        Password</label>
                    <input type="password" id="confirm_password" name="confirm_password"
                        class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        placeholder="Sugam@123">
                    <span toggle="#confirm_password"
                        class="fa fa-fw fa-eye field-icon toggle-password absolute py-2 cursor-pointer"
                        style="right: 10px;"></span>
                </div>
                <div>
                    <span id="passwordError" style="font-size: 14px;"></span>
                </div>
                <div class="mb-4">
                    <input type="hidden" id="userData" name="userData" value="{{ $currentUrl }}"
                        class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <button type="submit"
                    class="text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline flex justify-center mx-auto w-full"
                    id = "reset-password" style="background-color: #fb6535;cursor: not-allowed;" disabled>Reset Password
                </button>
            </form>
        </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            window.onload = function() {
                var urlParams = new URLSearchParams(window.location.search);
                var urlName = urlParams.get('expiration');

                var url = window.location.href;
                var urlfailedPass = url.endsWith('?failed_pass')
                if (urlfailedPass) {
                    $('#notification').removeClass('hidden');
                }
               
                var urlPasswordPolicy = url.endsWith('?pass_policy')
                 if (urlPasswordPolicy) {
                    $('#notification').removeClass('hidden');
                    $('#notification').children().first().text("Password does not match policy. Try again.");

                }
                var expirationTimestamp = parseInt(urlName, 10);
                var currentTimestamp = Math.floor(Date.now() / 1000);
                if (expirationTimestamp < currentTimestamp) {
                    $("#reset-password").addClass('cursor-not-allowed');
                    $("#password").prop('disabled', true);
                    $("#confirm_password").prop('disabled', true);
                    $('#notification').removeClass('hidden');
                    $('#notification').children().first().text("Reset Password link is expiration.");

                }


            };

            $(document).ready(function() {

                $('#notification').on('click', function() {
                    $('#notification').addClass('hidden');
                });

                $(".toggle-password").click(function() {
                    $(this).toggleClass("fa-eye fa-eye-slash");
                    var input = $($(this).attr("toggle"));
                    if (input.attr("type") === "password") {
                        input.attr("type", "text");
                    } else {
                        input.attr("type", "password");
                    }
                });

                $('#password').on('keyup', function() {
                    var password = $(this).val();
                    var hasUpperCase = /[A-Z]/.test(password);
                    var hasLowerCase = /[a-z]/.test(password);
                    var hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
                    var hasNumber = /\d/.test(password);

                    if (password.length >= 8 && hasUpperCase && hasLowerCase && hasSpecialChar && hasNumber) {
                        $('#passwordError').text('Password is strong!').css('color', 'green');
                        
                    } else {
                        var message = 'Password should ';

                        if (password.length != 0 && password.length < 8) {
                            message += 'be at least ' + password.length + ' characters long and ';
                        }
                        if (!hasUpperCase) {
                            message += 'least one uppercase letter, ';
                        }
                        if (!hasLowerCase) {
                            message += 'least one lowercase letter, ';
                        }
                        if (!hasSpecialChar) {
                            message += 'least one special character, ';
                        }

                        if (!hasNumber) {
                            message += 'least one number, ';
                        }
                        message = message.replace(/,\s*$/, ''); // Remove trailing comma and space

                        $('#passwordError').text(message).css('color', 'red');
                    }
                });

                $('#confirm_password').on('keyup',function(){
                    var checkPassword = $('#password').val();
                    var checkConfirmPassword = $('#confirm_password').val();
                    if(checkPassword == checkConfirmPassword)
                    {
                         $("#reset-password").prop('disabled', false);
                        $("#reset-password").css('cursor', 'default');
                        $('#passwordError').text('');
                         $('#passwordError').text('Password match').css('color', 'green');
                    }else{
                        $('#passwordError').text('');
                    $('#passwordError').text('Confirm Password does not match.').css('color', 'red');
                    }
                   
                })

                $('#resetPasswordForm').submit(function(event) {
                    event.preventDefault();

                    var password = $('#password').val();
                    var confirmPassword = $('#confirm_password').val();
                    $('#passwordError').text('');


                    if (password.length < 8) {
                        $('#passwordError').text('Password must be at least 8 characters long').css('color',
                            'red');
                        return false;
                    }

                    if (password !== confirmPassword) {
                        $('#passwordError').text('Passwords do not match!').css('color', 'red');
                        return false;
                    }

                    $('#resetPasswordForm').off('submit').submit();
                });
            });
        </script>
    </div>
</body>

</html>
