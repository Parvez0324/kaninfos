<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Site-wide SEO defaults
    |--------------------------------------------------------------------------
    | Page-specific values below override these defaults.
    */
    'default' => [
        'title' => 'KAN Infocom | IT Solutions, Data Analytics & Digital Transformation',
        'description' => 'KAN Infocom delivers business intelligence, Qlik data integration, cloud analytics, IT staffing, application services and HR technology solutions.',
        'type' => 'website',
        'robots' => 'index,follow',
        'schema_type' => 'Organization',
    ],

    /*
    |--------------------------------------------------------------------------
    | Page metadata
    |--------------------------------------------------------------------------
    | Keys must match the URL path, without the leading slash.
    */
    'pages' => [
        '' => [
            'title' => 'KAN Infocom | IT Solutions, Data Analytics & Digital Transformation',
            'description' => 'KAN Infocom is a multi-technology IT solutions provider delivering business intelligence, Qlik analytics, data integration, cloud services, staffing and HR technology solutions.',
            'schema_type' => 'WebSite',
        ],
        'about' => [
            'title' => 'About KAN Infocom | IT Services & Technology Solutions',
            'description' => 'Learn about KAN Infocom, our technology capabilities, global delivery presence and approach to business intelligence, enterprise applications and digital transformation.',
        ],
        'bi' => [
            'title' => 'Embedded Analytics & Business Intelligence Services | KAN Infocom',
            'description' => 'Build embedded analytics experiences with Qlik and modern BI. KAN Infocom helps organizations integrate dashboards, analytics and insights into business applications and portals.',
            'schema_type' => 'Service',
            'service_name' => 'Business Intelligence and Embedded Analytics',
        ],
        'qlik' => [
            'title' => 'Qlik Data Integration, CDC & Data Quality Services | KAN Infocom',
            'description' => 'Implement Qlik Talend Cloud, Qlik Replicate, change data capture, data transformation and data quality solutions with KAN Infocom.',
            'schema_type' => 'Service',
            'service_name' => 'Qlik Data Integration and Data Quality',
        ],
        'datavisualization' => [
            'title' => 'Qlik Cloud Analytics, AI & Data Visualization | KAN Infocom',
            'description' => 'Turn enterprise data into decisions with Qlik Cloud Analytics, interactive dashboards, predictive analytics, reporting and embedded analytics from KAN Infocom.',
            'schema_type' => 'Service',
            'service_name' => 'Qlik Analytics and Data Visualization',
        ],
        'staffing' => [
            'title' => 'IT Staffing & Resource Augmentation Services | KAN Infocom',
            'description' => 'Scale technology teams with contract staffing, permanent recruitment, contract-to-hire and offshore resource augmentation services from KAN Infocom.',
            'schema_type' => 'Service',
            'service_name' => 'IT Staffing and Resource Augmentation',
        ],
        'hrms' => [
            'title' => 'HRMS Software & Human Resource Management Solutions | KAN Infocom',
            'description' => 'Manage employee lifecycle processes with HRMS capabilities for employee records, onboarding, leave, attendance, payroll and workforce administration.',
            'schema_type' => 'Service',
            'service_name' => 'HRMS and Human Resource Management Solutions',
        ],
        'cloudanalytics' => [
            'title' => 'Cloud Analytics & Data Modernization Services | KAN Infocom',
            'description' => 'Modernize data platforms and analytics with secure, scalable cloud solutions across Azure, AWS and Google Cloud from KAN Infocom.',
            'schema_type' => 'Service',
            'service_name' => 'Cloud Analytics and Data Modernization',
        ],
        'businessolutions' => [
            'title' => 'Enterprise Business Solutions, ERP, CRM & AI | KAN Infocom',
            'description' => 'Improve business operations with enterprise applications, ERP, CRM, HRMS, analytics and AI-enabled business solutions from KAN Infocom.',
            'schema_type' => 'Service',
            'service_name' => 'Enterprise Business Solutions',
        ],
        'contact' => [
            'title' => 'Contact KAN Infocom | India, UAE & USA',
            'description' => 'Contact KAN Infocom to discuss Qlik analytics, data integration, cloud solutions, IT staffing, HRMS and enterprise application services.',
            'schema_type' => 'ContactPage',
        ],
        'career' => [
            'title' => 'Careers at KAN Infocom | Explore Job Opportunities',
            'description' => 'Explore career opportunities at KAN Infocom and join a team delivering technology, analytics, cloud and enterprise solutions.',
            'schema_type' => 'WebPage',
        ],
        'privacypolicy' => [
            'title' => 'Privacy Policy | KAN Infocom',
            'description' => 'Read the KAN Infocom website privacy policy to understand how information is collected, used and protected.',
            'robots' => 'noindex,follow',
            'schema_type' => 'WebPage',
        ],
    ],
];
