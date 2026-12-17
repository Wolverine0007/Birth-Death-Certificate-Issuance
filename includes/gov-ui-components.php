<?php
/**
 * Reusable Government UI Components
 * Include this file and call the functions to render tricolor, accessibility toolbar, and footer.
 */

function renderTricolorStripe() {
    echo '<div class="tricolor-stripe" role="presentation"></div>';
}

function renderAccessibilityToolbar($jsPath = 'js/accessibility.js') {
    ?>
    <div class="accessibility-toolbar">
        <div class="container">
            <a href="#main-content" class="skip-link">Skip to Main Content</a>
            <span class="a11y-label">Screen Reader Access</span>
            <span class="a11y-divider"></span>
            <span class="a11y-label">Text Size:</span>
            <button class="a11y-btn a11y-font-btn" data-size="small" onclick="changeFontSize('small')" title="Decrease font size">A-</button>
            <button class="a11y-btn a11y-font-btn" data-size="normal" onclick="changeFontSize('normal')" title="Normal font size">A</button>
            <button class="a11y-btn a11y-font-btn" data-size="large" onclick="changeFontSize('large')" title="Increase font size">A+</button>
            <span class="a11y-divider"></span>
            <button class="a11y-btn" id="hcToggle" onclick="toggleHighContrast()" title="Toggle High Contrast">
                <i class="fas fa-adjust"></i>
            </button>
        </div>
    </div>
    <script src="<?php echo $jsPath; ?>"></script>
    <?php
}

function renderGovFooter() {
    ?>
    <footer class="gov-footer-enhanced">
        <div class="container">
            <div class="footer-main">
                <div>
                    <h4>About the Portal</h4>
                    <p>Official portal for online registration of Births and Deaths under the Registration of Births and Deaths Act, 1969. This portal enables citizens to apply for birth and death certificates from anywhere.</p>
                    <p style="margin-top: 12px;">
                        <strong>Helpline:</strong> 1800-XXX-XXXX (Toll Free)<br>
                        <strong>Email:</strong> support@crsorgi.gov.in
                    </p>
                </div>
                <div>
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="https://www.india.gov.in" target="_blank" rel="noopener">india.gov.in</a></li>
                        <li><a href="https://www.mha.gov.in" target="_blank" rel="noopener">Ministry of Home Affairs</a></li>
                        <li><a href="https://www.digitalindia.gov.in" target="_blank" rel="noopener">Digital India</a></li>
                        <li><a href="https://www.digilocker.gov.in" target="_blank" rel="noopener">DigiLocker</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Related Links</h4>
                    <ul>
                        <li><a href="#">Registration of Births & Deaths Act</a></li>
                        <li><a href="#">CRS - Civil Registration System</a></li>
                        <li><a href="#">Right to Information</a></li>
                        <li><a href="#">Grievance Redressal</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Policies</h4>
                    <ul>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Accessibility Statement</a></li>
                        <li><a href="#">Hyperlinking Policy</a></li>
                        <li><a href="#">Copyright Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-nic-strip">
            <div class="container">
                Website designed, developed and hosted by <strong>National Informatics Centre (NIC)</strong>, Ministry of Electronics & Information Technology, Government of India
            </div>
        </div>
        <div class="footer-copyright">
            <div class="container">
                &copy; <?php echo date('Y'); ?> Content owned by Ministry of Home Affairs, Government of India. All rights reserved.
            </div>
        </div>
    </footer>
    <?php
}

function renderProgressStepper($status) {
    $steps = [
        ['label' => 'Applied', 'hindi' => 'aavedan'],
        ['label' => 'Document Check', 'hindi' => 'dastaavez jaanch'],
        ['label' => 'Under Review', 'hindi' => 'sameeksha mein'],
        ['label' => 'Approved', 'hindi' => 'sveekriti'],
        ['label' => 'Certificate Issued', 'hindi' => 'pramaan patra jaari']
    ];

    $statusMap = [
        'Draft' => 0, 'Pending' => 1, 'Under Review' => 2,
        'Approved' => 3, 'Certificate Issued' => 4, 'Rejected' => -1
    ];

    $currentStep = isset($statusMap[$status]) ? $statusMap[$status] : 0;
    $isRejected = ($status === 'Rejected');

    echo '<div class="progress-stepper">';
    foreach ($steps as $i => $step) {
        $stepNum = $i + 1;
        $class = 'stepper-step';
        $icon = $stepNum;

        if ($isRejected && $i === 2) {
            $class .= ' rejected';
            $icon = '&#10005;';
        } elseif ($i < $currentStep || ($i === $currentStep && $i === count($steps) - 1 && !$isRejected)) {
            $class .= ' completed';
            $icon = '&#10003;';
        } elseif ($i === $currentStep && !$isRejected) {
            $class .= ' active';
        }

        echo "<div class=\"$class\">";
        echo "<div class=\"stepper-circle\">$icon</div>";
        echo "<div class=\"stepper-label\">{$step['label']}</div>";
        echo "</div>";
    }
    echo '</div>';
}
?>
