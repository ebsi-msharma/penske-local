<?php
// Static data for now (API will replace later)
?>

<div class="plan-comparison-wrapper">

    <div class="plan-tabs">
        <button class="plan-tab active" data-target="medical">Medical plan chart</button>
        <button class="plan-tab" data-target="dental">Dental plan chart</button>
    </div>

    <!-- MEDICAL TABLE -->
    <div class="table-scroll plan-table-wrap active" id="medical">
        <table class="plan-table">
            <thead>
                <tr>
                    <th>Feature</th>
                    <th>Standard PPO</th>
                    <th>Standard HMO</th>
                    <th>HSA Plan</th>
                    <th>Standard PPO</th>
                    <th>Standard x</th>
                    <th>Standard y</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>In Network Individual Deductible</td>
                    <td>$6350</td>
                    <td>$6350</td>
                    <td>$6350</td>
                    <td>$6350</td>
                    <td>$10000</td>
                    <td>$10000</td>
                </tr>

                <tr>
                    <td>OON Individual Deductible</td>
                    <td>$5000</td>
                    <td>$5000</td>
                    <td>$5000</td>
                    <td>$5000</td>
                    <td>$10000</td>
                    <td>$10000</td>
                </tr>

                <tr>
                    <td>In Network Family Deductible</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>0</td>
                    <td>$10000</td>
                    <td>$10000</td>
                </tr>

                <tr>
                    <td>OON Family Deductible</td>
                    <td>$12700</td>
                    <td>$12700</td>
                    <td>$12700</td>
                    <td>$12700</td>
                    <td>$10000</td>
                    <td>$10000</td>
                </tr>

                <tr>
                    <td>In Network Family OOP Max</td>
                    <td>$10000</td>
                    <td>$10000</td>
                    <td>$10000</td>
                    <td>$10000</td>
                    <td>$10000</td>
                    <td>$10000</td>
                </tr>

                
            </tbody>
        </table>
    </div>

    <!-- DENTAL TABLE -->
    <div class="table-scroll plan-table-wrap" id="dental">
        <table class="plan-table">
            <thead>
                <tr>
                    <th>Feature</th>
                    <th>Basic</th>
                    <th>Enhanced</th>
                    <th>Premium</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Annual Maximum</td>
                    <td>$1,000</td>
                    <td>$1,500</td>
                    <td>$2,000</td>
                </tr>
                <tr>
                    <td>Preventive</td>
                    <td>100%</td>
                    <td>100%</td>
                    <td>100%</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
document.querySelectorAll('.plan-tab').forEach(tab => {
    tab.addEventListener('click', function () {

        // Remove active from all tabs
        document.querySelectorAll('.plan-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.plan-table-wrap').forEach(t => t.classList.remove('active'));

        // Activate clicked tab
        this.classList.add('active');
        document.getElementById(this.dataset.target).classList.add('active');
    });
});
</script>
