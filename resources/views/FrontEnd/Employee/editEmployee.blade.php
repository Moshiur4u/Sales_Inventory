<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
        integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <?!= include('JavaScript'); ?>
</head>

<body>
    <fieldset>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <form id="myForm" onsubmit="handleFormSubmit(this)">
                        <p class="h4 mb-4 text-center">Monthly Report Checking tools</p>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="br_code">Branch Code<sup style="color:red;">*</sup></label>
                                <input type="text" class="form-control" id="br_code" name="br_code"
                                    placeholder="Branch Code">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="br_namee">Branch Name<sup style="color:red;">*</sup></label>
                                <input type="text" class="form-control" id="br_name" name="br_name"
                                    placeholder="Branch Name">
                            </div>
                            <hr>
                        </div>
                </div>
                <div class="row ">
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Balance Sheet Loan-Balance <sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">General Loan</label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="General Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Micro Enterprise Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="ME Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Agriculture Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Agriculture Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Hand/Emergency Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Emergency Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Water and Sanitation Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="WAS Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Agriculture (SMAP) Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="SMAP Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Seasonal Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Seasonal Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Consumer Product Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Consumer Loan Amount" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Aging Loan-Balance<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">General Loan</label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="General Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Micro Enterprise Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="ME Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Agriculture Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Agriculture Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Hand/Emergency Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Emergency Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Water and Sanitation Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="WAS Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Agriculture (SMAP) Loan</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="SMAP Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Seasonal Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Seasonal Loan Amount" required>
                                </div>
                                <div class="col">
                                    <label for="email">Consumer Product Loan </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Consumer Loan Amount" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Balance Sheet Saving's-Balance <sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">General Savings </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="GS" required>
                                </div>
                                <div class="col">
                                    <label for="email">Contractual Savings </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="CS" required>
                                </div>
                                <div class="col">
                                    <label for="email">Voluntary Savings </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Voluntary Savings " required>
                                </div>
                                <div class="col">
                                    <label for="email">Time Deposit</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Time Deposit">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Saving's Porfolio Balance<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">General Savings </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="GS" required>
                                </div>
                                <div class="col">
                                    <label for="email">Contractual Savings </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="CS" required>
                                </div>
                                <div class="col">
                                    <label for="email">Voluntary Savings </label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Voluntary Savings " required>
                                </div>
                                <div class="col">
                                    <label for="email">Time Deposit</label>
                                    <input type="text" class="form-control" id="amount" name="amount"
                                        placeholder="Time Deposit">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Saving's Porfolio Customer Size<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Customer Size </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Customer Size" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Statistics Active Customer<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Statistics Active Customer </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Customer Size" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Saving's Porfolio Customer Size<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Customer Size </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Customer Size" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Statistics Active Customer<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Statistics Active Customer </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Customer Size" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Blanch Sheet Micro Insurance<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Micro Insurance Blanch </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Customer Size" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">

                            <div class="card-header bg-primary text-center">
                                <p>Statistics Micro Insurance<sup style="color:red;">*</sup></p>
                            </div>
                            <div class="card-body">
                                <div class="col">
                                    <label for="text">Statistics Micro Insurance Blanch </label>
                                    <input type="text" class="form-control" id="account" name="account"
                                        placeholder="Micro Insurance Blanch" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Save</button>
                    </form>
                    <div id="output"></div>
                </div>
            </div>
        </div>
    </fieldset>

</body>

</html>
