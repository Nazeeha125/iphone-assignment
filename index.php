<!-- Professional DOM Manipulation Section -->
<section class="dom-demo-section" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 5rem 0;">
    <div class="container">
        <h2 style="text-align: center; margin-bottom: 3rem; color: var(--text-color);">Interactive Experience</h2>
        
        <div class="demo-tabs" style="display: flex; justify-content: center; margin-bottom: 2rem; gap: 1rem;">
            <button id="xml-btn" class="tab-btn" style="padding: 1rem 2rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; transition: all 0.3s ease;">Load XML Data</button>
            <button id="json-btn" class="tab-btn" style="padding: 1rem 2rem; background: #ccc; color: var(--text-color); border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; transition: all 0.3s ease;">Load JSON Data</button>
            <button id="dom-btn" class="tab-btn active" style="padding: 1rem 2rem; background: var(--primary-color); color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; transition: all 0.3s ease;">Interactive Features</button>
        </div>
        
        <div id="data-display" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); min-height: 500px;">
            <!-- Professional DOM Features will be loaded here -->
            <div class="dom-features-container">
                <h3 style="text-align: center; margin-bottom: 2rem; color: var(--text-color);">Experience Our Interactive Features</h3>
                
                <!-- Feature 1: Real-time Product Customizer -->
                <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-color); margin-bottom: 1rem;">🎨 iPhone Color Customizer</h4>
                    <p style="color: var(--light-text); margin-bottom: 1.5rem;">See how different colors look on your iPhone</p>
                    
                    <div class="color-selector" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                        <button class="color-option active" data-color="natural" style="padding: 1rem; background: #8B8B8B; color: white; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Titanium Natural</button>
                        <button class="color-option" data-color="blue" style="padding: 1rem; background: #0071e3; color: white; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Titanium Blue</button>
                        <button class="color-option" data-color="white" style="padding: 1rem; background: #F5F5F7; color: #333; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Titanium White</button>
                        <button class="color-option" data-color="black" style="padding: 1rem; background: #1D1D1F; color: white; border: none; border-radius: 8px; cursor: pointer; transition: all 0.3s ease;">Titanium Black</button>
                    </div>
                    
                    <div class="iphone-preview" style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px;">
                        <div class="iphone-mockup" style="width: 200px; height: 400px; background: #8B8B8B; margin: 0 auto; border-radius: 30px; padding: 15px; position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.3); transition: all 0.5s ease;">
                            <div style="background: #1D1D1F; width: 100%; height: 100%; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                iPhone 15 Pro
                            </div>
                        </div>
                        <p style="margin-top: 1rem; color: white; font-weight: bold;" id="selected-color">Selected: Titanium Natural</p>
                    </div>
                </div>

                <!-- Feature 2: Real-time Price Calculator -->
                <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
                    <h4 style="color: var(--primary-color); margin-bottom: 1rem;">💰 Storage & Price Calculator</h4>
                    <p style="color: var(--light-text); margin-bottom: 1.5rem;">Choose your storage and see the price update in real-time</p>
                    
                    <div class="storage-options" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                        <div class="storage-option active" data-storage="128" data-price="999" style="padding: 1.5rem; background: var(--primary-color); color: white; border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                            <div style="font-size: 1.2rem; font-weight: bold;">128GB</div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">Base Model</div>
                        </div>
                        <div class="storage-option" data-storage="256" data-price="1149" style="padding: 1.5rem; background: #e9ecef; color: var(--text-color); border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                            <div style="font-size: 1.2rem; font-weight: bold;">256GB</div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">+ Rs150</div>
                        </div>
                        <div class="storage-option" data-storage="512" data-price="1299" style="padding: 1.5rem; background: #e9ecef; color: var(--text-color); border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                            <div style="font-size: 1.2rem; font-weight: bold;">512GB</div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">+ Rs300</div>
                        </div>
                        <div class="storage-option" data-storage="1024" data-price="1499" style="padding: 1.5rem; background: #e9ecef; color: var(--text-color); border-radius: 10px; text-align: center; cursor: pointer; transition: all 0.3s ease;">
                            <div style="font-size: 1.2rem; font-weight: bold;">1TB</div>
                            <div style="font-size: 0.9rem; opacity: 0.9;">+ Rs500</div>
                        </div>
                    </div>
                    
                    <div class="price-summary" style="text-align: center; padding: 1.5rem; background: white; border-radius: 10px; border: 2px solid var(--primary-color);">
                        <div style="font-size: 0.9rem; color: var(--light-text);">Total Price</div>
                        <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary-color);" id="dynamic-price">Rs999.00</div>
                        <div style="font-size: 0.9rem; color: var(--light-text);" id="storage-selected">128GB Storage</div>
                    </div>
                </div>

                <!-- Feature 3: Interactive Comparison Table -->
                <div class="feature-card" style="background: #f8f9fa; padding: 2rem; border-radius: 10px;">
                    <h4 style="color: var(--primary-color); margin-bottom: 1rem;">📊 Compare iPhone Models</h4>
                    <p style="color: var(--light-text); margin-bottom: 1.5rem;">Click on features to see how different models compare</p>
                    
                    <div class="comparison-table">
                        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden;">
                            <thead>
                                <tr style="background: var(--primary-color); color: white;">
                                    <th style="padding: 1rem; text-align: left;">Feature</th>
                                    <th style="padding: 1rem; text-align: center;">iPhone 15</th>
                                    <th style="padding: 1rem; text-align: center;">iPhone 15 Pro</th>
                                    <th style="padding: 1rem; text-align: center;">iPhone 15 Pro Max</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="feature-row" data-feature="display" style="border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.3s ease;">
                                    <td style="padding: 1rem; font-weight: bold;">Display</td>
                                    <td style="padding: 1rem; text-align: center;">6.1" Super Retina XDR</td>
                                    <td style="padding: 1rem; text-align: center;">6.1" Super Retina XDR</td>
                                    <td style="padding: 1rem; text-align: center;">6.7" Super Retina XDR</td>
                                </tr>
                                <tr class="feature-row" data-feature="chip" style="border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.3s ease;">
                                    <td style="padding: 1rem; font-weight: bold;">Chip</td>
                                    <td style="padding: 1rem; text-align: center;">A16 Bionic</td>
                                    <td style="padding: 1rem; text-align: center;">A17 Pro</td>
                                    <td style="padding: 1rem; text-align: center;">A17 Pro</td>
                                </tr>
                                <tr class="feature-row" data-feature="camera" style="border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.3s ease;">
                                    <td style="padding: 1rem; font-weight: bold;">Camera</td>
                                    <td style="padding: 1rem; text-align: center;">48MP Main</td>
                                    <td style="padding: 1rem; text-align: center;">48MP Main + 12MP Telephoto</td>
                                    <td style="padding: 1rem; text-align: center;">48MP Main + 12MP 5x Telephoto</td>
                                </tr>
                                <tr class="feature-row" data-feature="battery" style="border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.3s ease;">
                                    <td style="padding: 1rem; font-weight: bold;">Battery Life</td>
                                    <td style="padding: 1rem; text-align: center;">Up to 20 hours</td>
                                    <td style="padding: 1rem; text-align: center;">Up to 23 hours</td>
                                    <td style="padding: 1rem; text-align: center;">Up to 29 hours</td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div id="feature-detail" style="margin-top: 1.5rem; padding: 1rem; background: #e8f4f8; border-radius: 8px; display: none;">
                            <h5 style="margin: 0; color: var(--primary-color);" id="detail-title">Feature Details</h5>
                            <p style="margin: 0.5rem 0 0 0; color: var(--text-color);" id="detail-description">Click on a feature above to see detailed information</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Professional DOM Manipulation Features
document.addEventListener('DOMContentLoaded', function() {
    initializeDOMFeatures();
});

function initializeDOMFeatures() {
    // iPhone Color Customizer
    initializeColorCustomizer();
    
    // Price Calculator
    initializePriceCalculator();
    
    // Comparison Table
    initializeComparisonTable();
}

function initializeColorCustomizer() {
    const colorOptions = document.querySelectorAll('.color-option');
    const iphoneMockup = document.querySelector('.iphone-mockup');
    const selectedColorText = document.getElementById('selected-color');
    
    const colorMap = {
        'natural': '#8B8B8B',
        'blue': '#0071e3', 
        'white': '#F5F5F7',
        'black': '#1D1D1F'
    };
    
    const colorNames = {
        'natural': 'Titanium Natural',
        'blue': 'Titanium Blue',
        'white': 'Titanium White', 
        'black': 'Titanium Black'
    };
    
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            colorOptions.forEach(opt => {
                opt.style.transform = 'scale(1)';
                opt.style.boxShadow = 'none';
            });
            
            // Add active class to clicked option
            this.style.transform = 'scale(1.05)';
            this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
            
            // Get selected color
            const color = this.getAttribute('data-color');
            const hexColor = colorMap[color];
            const colorName = colorNames[color];
            
            // Update iPhone mockup color with smooth transition
            iphoneMockup.style.background = hexColor;
            iphoneMockup.style.transform = 'scale(1.02)';
            
            // Update selected color text
            selectedColorText.textContent = `Selected: ${colorName}`;
            selectedColorText.style.color = hexColor;
            
            // Reset transform after animation
            setTimeout(() => {
                iphoneMockup.style.transform = 'scale(1)';
            }, 300);
        });
    });
}

function initializePriceCalculator() {
    const storageOptions = document.querySelectorAll('.storage-option');
    const dynamicPrice = document.getElementById('dynamic-price');
    const storageSelected = document.getElementById('storage-selected');
    
    storageOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            storageOptions.forEach(opt => {
                opt.style.background = '#e9ecef';
                opt.style.color = 'var(--text-color)';
            });
            
            // Add active class to clicked option
            this.style.background = 'var(--primary-color)';
            this.style.color = 'white';
            
            // Get storage and price
            const storage = this.getAttribute('data-storage');
            const price = this.getAttribute('data-price');
            
            // Update price with counting animation
            animatePriceChange(dynamicPrice, price);
            storageSelected.textContent = `${storage}GB Storage`;
        });
    });
}

function animatePriceChange(element, targetPrice) {
    const currentPrice = parseFloat(element.textContent.replace('Rs', ''));
    const target = parseFloat(targetPrice);
    const duration = 1000; // 1 second
    const steps = 60;
    const stepTime = duration / steps;
    const priceDiff = target - currentPrice;
    let currentStep = 0;
    
    const timer = setInterval(() => {
        currentStep++;
        const progress = currentStep / steps;
        
        // Easing function for smooth animation
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        const currentValue = currentPrice + (priceDiff * easeOutQuart);
        
        element.textContent = `Rs${currentValue.toFixed(2)}`;
        
        if (currentStep === steps) {
            clearInterval(timer);
            element.textContent = `Rs${target.toFixed(2)}`;
        }
    }, stepTime);
}

function initializeComparisonTable() {
    const featureRows = document.querySelectorAll('.feature-row');
    const featureDetail = document.getElementById('feature-detail');
    const detailTitle = document.getElementById('detail-title');
    const detailDescription = document.getElementById('detail-description');
    
    const featureDetails = {
        'display': {
            title: 'Display Technology',
            description: 'Super Retina XDR display with ProMotion technology for smooth scrolling and responsive performance. The Pro models feature Always-On display and higher brightness levels.'
        },
        'chip': {
            title: 'Processor Performance', 
            description: 'A17 Pro chip with 6-core CPU and 6-core GPU delivers up to 20% faster performance. Pro models include hardware-accelerated ray tracing and AV1 decoding.'
        },
        'camera': {
            title: 'Camera System',
            description: 'Advanced camera systems with computational photography. Pro models feature telephoto lenses with optical zoom and ProRAW capabilities for professional photography.'
        },
        'battery': {
            title: 'Battery Life',
            description: 'All-day battery life optimized for typical usage. Pro Max model offers the longest battery life in iPhone history with up to 29 hours of video playback.'
        }
    };
    
    featureRows.forEach(row => {
        row.addEventListener('click', function() {
            // Remove highlight from all rows
            featureRows.forEach(r => {
                r.style.background = 'transparent';
            });
            
            // Add highlight to clicked row
            this.style.background = '#f0f7ff';
            
            // Get feature and show details
            const feature = this.getAttribute('data-feature');
            const detail = featureDetails[feature];
            
            if (detail) {
                detailTitle.textContent = detail.title;
                detailDescription.textContent = detail.description;
                featureDetail.style.display = 'block';
                
                // Smooth scroll to details
                featureDetail.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'nearest' 
                });
            }
        });
        
        // Add hover effects
        row.addEventListener('mouseenter', function() {
            if (this.style.background !== 'rgb(240, 247, 255)') {
                this.style.background = '#f8f9fa';
            }
        });
        
        row.addEventListener('mouseleave', function() {
            if (this.style.background !== 'rgb(240, 247, 255)') {
                this.style.background = 'transparent';
            }
        });
    });
}

// Update the demonstrateDOM function to show these professional features
function demonstrateDOM() {
    // This will already be shown since it's the default active tab
    updateActiveTab('dom-btn');
}
</script>

<style>
/* Additional styles for the professional DOM features */
.color-option:hover, .storage-option:hover, .feature-row:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

.storage-option {
    border: 2px solid transparent;
}

.storage-option.active {
    border-color: var(--primary-color);
}

.feature-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
</style>