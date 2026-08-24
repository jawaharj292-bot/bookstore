import os
import re
import glob

php_files = glob.glob('*.php')

issues = {
    'hardcoded_db': [],
    'sql_injection_risk': [],
    'missing_isset': [],
    'undefined_variables': [],
    'file_errors': []
}

for f in php_files:
    try:
        with open(f, 'r', encoding='utf-8', errors='ignore') as file:
            content = file.read()
            lines = content.split('\n')
            
            for i, line in enumerate(lines):
                line_lower = line.lower()
                
                # Check hardcoded DB
                if 'new mysqli' in line or 'mysqli_connect' in line:
                    if not 'config.php' in f:
                        issues['hardcoded_db'].append(f"{f}:{i+1} - {line.strip()}")
                
                # Check SQL Injection risk in query strings
                if '->query' in line_lower and ('$' in line and not 'prepare' in line_lower):
                    if not 'COUNT(DISTINCT' in line and not 'SUM(' in line:
                        issues['sql_injection_risk'].append(f"{f}:{i+1} - {line.strip()}")
                        
                # Check basic $_POST / $_GET usage (crude check for isset)
                if '$_POST[' in line or '$_GET[' in line:
                    if 'isset(' not in line and 'empty(' not in line:
                        issues['missing_isset'].append(f"{f}:{i+1} - {line.strip()}")

    except Exception as e:
        issues['file_errors'].append(f"{f}: {e}")

print("=== Hardcoded DB Connections ===")
for i in issues['hardcoded_db']: print(i)

print("\n=== SQL Injection Risks ($conn->query with variables) ===")
for i in issues['sql_injection_risk']: print(i)

print("\n=== Possible Missing isset() on $_POST / $_GET ===")
for i in issues['missing_isset']: print(i)

