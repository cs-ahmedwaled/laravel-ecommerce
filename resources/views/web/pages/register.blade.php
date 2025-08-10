<x-header/>

<div class="breadcrumbs">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-12">
<div class="breadcrumbs-content">
<h1 class="page-title">Registration</h1>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<ul class="breadcrumb-nav">
<li><a href="index-2.html"><i class="lni lni-home"></i> Home</a></li>
<li>Registration</li>
</ul>
</div>
</div>
</div>
</div>


<div class="account-login section">
<div class="container">
<div class="row">
<div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
<div class="register-form">
<div class="title">
<h3>No Account? Register</h3>
<p>Registration takes less than a minute but gives you full control over your orders.</p>
</div>


    {{-------------- satrt form ----------------}}



    <form class="row" action="{{ route('store_register') }}" method="post">
        @csrf

        <div class="col-sm-6">
        @error('name')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <div class="form-group">
            <label for="reg-fn">Name</label>
            <input class="form-control" type="text" id="reg-fn" name="name" value="{{ old('name') }}" >
        </div>
    </div>



    <div class="col-sm-6">
        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <div class="form-group">
            <label for="reg-email">E-mail Address</label>
            <input class="form-control" type="email" id="reg-email" name="email" value="{{ old('email') }}">
        </div>
    </div>



    <div class="col-sm-6">
        @error('password')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <div class="form-group">
            <label for="reg-pass">Password</label>
            <input class="form-control" type="password" id="reg-pass" name="password" >
        </div>
    </div>



    <div class="button">
        <button class="btn" type="submit">Register</button>
    </div>


    <p class="outer-link">Already have an account?>
        <a href="login.html">Login Now</a>
    </p>

    </form>



    {{-------------- end form ----------------}}



</div>
</div>
</div>
</div>
</div>




<x-footer/>