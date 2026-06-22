<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Size Guide';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    <style>
        .page-header { background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%); color: #fff; padding: 100px 0 60px; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .guide-section { padding: 80px 0; }
        .guide-content { max-width: 900px; margin: 0 auto; }
        .guide-card { background: var(--bg-secondary); border-radius: 12px; padding: 30px; margin-bottom: 30px; }
        .guide-card h3 { margin-bottom: 20px; color: var(--accent-color); display: flex; align-items: center; gap: 10px; }
        .size-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .size-table th, .size-table td { padding: 12px 15px; text-align: center; border: 1px solid var(--border-color); }
        .size-table th { background: var(--accent-color); color: #fff; }
        .size-table tr:nth-child(even) { background: rgba(0,0,0,0.05); }
        .tips { background: var(--bg-secondary); border-radius: 12px; padding: 25px; margin-top: 30px; }
        .tips h3 { margin-bottom: 15px; }
        .tips ul { color: var(--text-muted); margin-left: 20px; }
        .tips li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Size Guide</h1>
            <p>Find your perfect fit with our measurement charts</p>
        </div>
    </section>
    
    <section class="guide-section">
        <div class="container">
            <div class="guide-content">
                <div class="guide-card">
                    <h3><i class="fas fa-tshirt"></i> How to Measure</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">Use a measuring tape and keep it snug but not tight.</p>
                    <ul style="color: var(--text-muted); margin-left: 20px;">
                        <li><strong>Chest:</strong> Measure around the fullest part of your chest</li>
                        <li><strong>Waist:</strong> Measure around your natural waistline</li>
                        <li><strong>Hips:</strong> Measure around the fullest part of your hips</li>
                    </ul>
                </div>
                
                <div class="guide-card">
                    <h3><i class="fas fa-vest"></i> Shirts & T-Shirts</h3>
                    <table class="size-table">
                        <tr><th>Size</th><th>Chest (in)</th><th>Waist (in)</th><th>Recommended For</th></tr>
                        <tr><td>S</td><td>36-38</td><td>30-32</td><td>Chest 36-38"</td></tr>
                        <tr><td>M</td><td>38-40</td><td>32-34</td><td>Chest 38-40"</td></tr>
                        <tr><td>L</td><td>40-42</td><td>34-36</td><td>Chest 40-42"</td></tr>
                        <tr><td>XL</td><td>42-44</td><td>36-38</td><td>Chest 42-44"</td></tr>
                        <tr><td>XXL</td><td>44-46</td><td>38-40</td><td>Chest 44-46"</td></tr>
                    </table>
                </div>
                
                <div class="guide-card">
                    <h3><i class="fas fa-socks"></i> Pants & Jeans</h3>
                    <table class="size-table">
                        <tr><th>Size</th><th>Waist (in)</th><th>Length (in)</th><th>Recommended For</th></tr>
                        <tr><td>28</td><td>28-29</td><td>30-32</td><td>Waist 28-29"</td></tr>
                        <tr><td>30</td><td>30-31</td><td>30-32</td><td>Waist 30-31"</td></tr>
                        <tr><td>32</td><td>32-33</td><td>30-32</td><td>Waist 32-33"</td></tr>
                        <tr><td>34</td><td>34-35</td><td>32-34</td><td>Waist 34-35"</td></tr>
                        <tr><td>36</td><td>36-37</td><td>32-34</td><td>Waist 36-37"</td></tr>
                        <tr><td>38</td><td>38-39</td><td>32-34</td><td>Waist 38-39"</td></tr>
                    </table>
                </div>
                
                <div class="guide-card">
                    <h3><i class="fas fa-shoe-prints"></i> Shoes</h3>
                    <table class="size-table">
                        <tr><th>US Size</th><th>UK Size</th><th>EU Size</th><th>Foot Length (cm)</th></tr>
                        <tr><td>7</td><td>6</td><td>40</td><td>25</td></tr>
                        <tr><td>8</td><td>7</td><td>41</td><td>26</td></tr>
                        <tr><td>9</td><td>8</td><td>42</td><td>27</td></tr>
                        <tr><td>10</td><td>9</td><td>43</td><td>28</td></tr>
                        <tr><td>11</td><td>10</td><td>44</td><td>29</td></tr>
                        <tr><td>12</td><td>11</td><td>45</td><td>30</td></tr>
                    </table>
                </div>
                
                <div class="tips">
                    <h3><i class="fas fa-lightbulb"></i> Fit Tips</h3>
                    <ul>
                        <li>If you're between sizes, we recommend sizing up for comfort</li>
                        <li>For slim fit styles, you may want to size down</li>
                        <li>Check the product description for specific fit information</li>
                        <li>Feel free to contact us via WhatsApp for personalized sizing advice</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
