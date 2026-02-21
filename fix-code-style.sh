#!/bin/bash

echo "🎨 Formatting code to match velentsAgents style..."
echo ""

# Check if PHP CS Fixer is installed
if ! command -v php-cs-fixer &> /dev/null; then
    echo "❌ PHP CS Fixer not found. Installing..."
    composer require --dev friendsofphp/php-cs-fixer --ignore-platform-req=ext-rdkafka
fi

# Step 1: PHP CS Fixer
echo "📝 Step 1/3: Running PHP CS Fixer..."
vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php

# Step 2: Fix comma spacing
echo ""
echo "📝 Step 2/3: Adding space before commas..."
find app config database routes -type f -name "*.php" -exec sed -i 's/\([a-zA-Z_$]\),/\1 ,/g' {} \;

# Step 3: Fix empty parentheses
echo ""
echo "📝 Step 3/3: Adding space in empty parentheses..."
find app config database routes -type f -name "*.php" -exec sed -i 's/()/( )/g' {} \;

echo ""
echo "✅ Code formatting complete!"
echo ""
echo "📊 Applied formatting:"
echo "  ✓ Space after ( and before )"
echo "  ✓ Space before ,"
echo "  ✓ Space before ;"
echo "  ✓ Space in empty ( )"
echo "  ✓ Space around ->"
echo "  ✓ Braces on same line"
echo "  ✓ All velentsAgents patterns"
echo ""
echo "📁 Fixed directories:"
echo "  - app/"
echo "  - config/"
echo "  - database/"
echo "  - routes/"
