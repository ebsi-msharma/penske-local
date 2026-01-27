# Benefits Rule Engine Plugin

A comprehensive WordPress plugin for managing and displaying employee benefits dynamically using a rule-based engine.

## Description

The Benefits Rule Engine is a powerful WordPress plugin designed specifically for Penske Automotive to manage employee benefits through a flexible rule-based system. It allows administrators to create complex rules that dynamically display different benefits based on employee attributes, roles, departments, and other criteria.

## Features

- **Rule-Based Engine**: Create complex conditional rules to determine benefit eligibility
- **Template System**: Customizable templates for different benefit types
- **API Integration**: Connect to external benefit providers via REST APIs
- **Data Mapping**: Transform external API data to internal formats
- **Shortcode Support**: Easy integration with WordPress pages via `[benefits_summary]`
- **Admin Dashboard**: Comprehensive admin interface for managing rules and templates
- **Logging System**: Track rule executions for debugging and auditing
- **Cache System**: Improve performance with built-in caching
- **REST API**: Optional REST API endpoints for external integrations

## Installation

1. Upload the `benefits-rule-penske` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to 'Benefits Rules' in the admin menu to configure

## Configuration

### API Endpoints

Edit `config/api-endpoints.php` to configure your benefit provider API endpoints.

### Template Tokens

Available tokens are defined in `config/template-tokens.php` and can be used in templates.

### Benefit Definitions

Customize benefit types in `config/benefit-definitions.php`.

## Usage

### Creating Rules

1. Go to Benefits Rules > Add New
2. Set rule name, description, and priority
3. Define conditions (e.g., department = "Sales")
4. Set actions (e.g., show_template = "medical")
5. Save the rule

### Using Shortcodes

Display benefits summary:
```
[benefits_summary]
```

Display specific benefit detail:
```
[benefit_detail type="medical"]
```

### Template Customization

Templates are located in `templates/benefits/` and can be customized to match your needs.

## System Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.7 or higher

## Support

For support, please contact Penske Automotive IT Department.

## Version

Current Version: 1.0.0

## License

GPL v2 or later

## Author

Penske Automotive
https://www.penskeautomotive.com/
