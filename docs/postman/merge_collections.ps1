# PowerShell script to merge all collection fragments into one final collection
# The script combines all the individual collection files in the collections directory

# Load the base collection
$baseCollection = Get-Content -Path "docs/postman/collections/base.json" | ConvertFrom-Json

# Get all the collection fragments
$collectionFiles = Get-ChildItem -Path "docs/postman/collections" -Filter "*.json" | Where-Object { $_.Name -ne "base.json" }

# Add each fragment to the base collection's 'item' array
foreach ($file in $collectionFiles) {
    $fragment = Get-Content -Path $file.FullName | ConvertFrom-Json
    $baseCollection.item += $fragment
}

# Save the merged collection
$baseCollection | ConvertTo-Json -Depth 100 | Out-File -Encoding utf8 -FilePath "docs/Vigil_Frontend_API.postman_collection.json"

Write-Host "Postman collection successfully merged and saved to docs/Vigil_Frontend_API.postman_collection.json" 