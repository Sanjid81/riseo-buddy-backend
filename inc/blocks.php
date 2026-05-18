<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;
use Carbon_Fields\Block;
use WpGraphQLCrb\Container as WpGraphQLCrbContainer;

add_action('carbon_fields_register_fields', 'headless_register_components');

function headless_register_components()
{
    WpGraphQLCrbContainer::register(
      
        /////////////////////////////////////////////
        //Home page blocks
        /////////////////////////////////////////////
      
        

        // Riseo Hero
        Block::make( __( 'Riseo Hero', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'sub_header_text', __( 'Sub Header Text', 'alumni' ) )
                ->set_default_value( 'A Product Studio by' ),
            Field::make( 'text', 'sub_header_link', __( 'Sub Header Link', 'alumni' ) )
                ->set_default_value( 'https://notionhive.com' ),
            Field::make( 'image', 'sub_header_logo', __( 'Sub Header Logo', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'text', 'heading', __( 'Heading', 'alumni' ) )
                ->set_default_value( 'Building Digital Products from Idea to Launch' ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( 'Developing digital products that enhance efficiency, open new opportunities, and enable sustainable business growth.' ),
            Field::make( 'text', 'cta_text', __( 'CTA Text', 'alumni' ) )
                ->set_default_value( 'Start Your Project' ),
            Field::make( 'text', 'cta_url', __( 'CTA URL', 'alumni' ) ),
            Field::make( 'file', 'video_file', __( 'Video File', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'text', 'logo_cloud_label', __( 'Logo Cloud Label', 'alumni' ) )
                ->set_default_value( 'Loved by Industry Leaders' ),
            Field::make( 'complex', 'logos', __( 'Logos', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'name', __( 'Name', 'alumni' ) ),
                    Field::make( 'image', 'logo', __( 'Logo', 'alumni' ) )->set_value_type( 'url' ),
                ] ),
        ] )
        ->set_icon('star-filled')
        ->set_keywords([__('Riseo Hero Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Hero section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),
              
        
        // Riseo Concept To Launch
        Block::make( __( 'Riseo Concept To Launch', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'From concept to launch, we build digital products that drive innovation, growth, and long-term business success.' ),
            Field::make( 'complex', 'steps', __( 'Steps', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'title', __( 'Title', 'alumni' ) ),
                    Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) ),
                    // Field::make( 'image', 'hoverimage', __( 'Hover Image', 'alumni' ) )->set_value_type( 'url' ),
                    // Field::make( 'file', 'hovervideo', __( 'Hover Video', 'alumni' ) )->set_value_type( 'url' ),
                ] ),
        ] )
        ->set_icon('grid-view')
        ->set_keywords([__('Riseo Concept To Launch Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Concept To Launch section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),
             
   

        // Riseo Featured Products
        Block::make( __( 'Riseo Featured Products', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( "Featured products we've brought to life" ),
            Field::make( 'text', 'header_button_label', __( 'Header Button Label', 'alumni' ) )
                ->set_default_value( "View all products" ),
            Field::make( 'text', 'header_button_url', __( 'Header Button URL', 'alumni' ) ),
            Field::make( 'complex', 'products', __( 'Products', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'name', __( 'Name', 'alumni' ) ),
                    Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) ),
                    Field::make( 'image', 'image', __( 'Product Image', 'alumni' ) )->set_value_type( 'url' ),
                    Field::make( 'text', 'button_label', __( 'Button Label', 'alumni' ) ),
                    Field::make( 'text', 'button_url', __( 'Button URL', 'alumni' ) ),
                    Field::make( 'textarea', 'features', __( 'Features (One per line)', 'alumni' ) )
                        ->set_default_value( "Feature 1\nFeature 2" ),
                ] )
        ] )
        ->set_icon('awards')
        ->set_keywords([__('Riseo Featured Products Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Featured Products section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),



        // Riseo Collaborative Process
        Block::make( __( 'Riseo Collaborative Process', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'A collaborative process that takes your product from early concept through design, development, and a successful launch.' ),
            Field::make( 'image', 'image', __( 'Main Process Image', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'complex', 'steps', __( 'Steps', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'title', __( 'Step Title', 'alumni' ) ),
                    Field::make( 'textarea', 'description', __( 'Step Description', 'alumni' ) ),
                ] )
        ] )
        ->set_icon('groups')
        ->set_keywords([__('Riseo Collaborative Process Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Collaborative Process section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),



        // Riseo Testimonials
        Block::make( __( 'Riseo Testimonials', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'Success stories from our product journey partners ' ),
            Field::make( 'text', 'cta_text', __( 'CTA Text', 'alumni' ) )
                ->set_default_value( 'Start Your Project' ),
            Field::make( 'text', 'cta_url', __( 'CTA URL', 'alumni' ) ),
            Field::make( 'complex', 'testimonials', __( 'Testimonials', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'textarea', 'content', __( 'Content', 'alumni' ) ),
                    Field::make( 'text', 'author', __( 'Author', 'alumni' ) ),
                    Field::make( 'text', 'role', __( 'Role', 'alumni' ) ),
                    Field::make( 'image', 'avatar', __( 'Avatar', 'alumni' ) )->set_value_type( 'url' ),
                    Field::make( 'select', 'column', __( 'Column', 'alumni' ) )
                        ->add_options( [
                            'middle' => 'Middle Column (Visible)',
                            'side' => 'Side Column (Opacity/Hover)',
                        ] )
                        ->set_default_value( 'side' ),
                ] )
        ] )
        ->set_icon('testimonial')
        ->set_keywords([__('Riseo Testimonials Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Testimonials section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        
        // Riseo Final CTA
        Block::make( __( 'Riseo Final CTA', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( "Ready to Turn Your\nIdea Into a Product?" ),
            Field::make( 'textarea', 'subtitle', __( 'Subtitle', 'alumni' ) )
                ->set_default_value( "Our team helps you validate, design, and launch digital products that users love. Let's build something amazing together." ),
            Field::make( 'text', 'btn1_text', __( 'Button 1 Text', 'alumni' ) )
                ->set_default_value( 'Notionhive' ),
            Field::make( 'text', 'btn1_url', __( 'Button 1 URL', 'alumni' ) ),
            Field::make( 'text', 'btn2_text', __( 'Button 2 Text', 'alumni' ) )
                ->set_default_value( 'View all products' ),
            Field::make( 'text', 'btn2_url', __( 'Button 2 URL', 'alumni' ) ),
            Field::make( 'text', 'btn3_text', __( 'Button 3 Text', 'alumni' ) )
                ->set_default_value( 'Start Your Project' ),
            Field::make( 'text', 'btn3_url', __( 'Button 3 URL', 'alumni' ) ),
        ] )
        ->set_icon('megaphone')
        ->set_keywords([__('Riseo Final CTA Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Final CTA section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),



        // Riseo Products Hero
        Block::make( __( 'Riseo Products Hero', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'pill_text', __( 'Sub-header Pill Text', 'alumni' ) )
                ->set_default_value( 'Our Products' ),
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( "Explore the digital products we've designed and built" ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( "From idea to launch, our products are built to solve real problems, improve workflows, and deliver meaningful user experiences." ),
        ] )
        ->set_icon('admin-site')
        ->set_keywords([__('Riseo Products Hero Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Products Hero section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        
        // Riseo Product Feature Detail
        Block::make( __( 'Riseo Product Feature Detail', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'header_title', __( 'Header Title', 'alumni' ) )
                ->set_default_value( 'Powerful features to boost your productivity' ),
            Field::make( 'text', 'header_cta_text', __( 'Header CTA Text', 'alumni' ) )
                ->set_default_value( 'Start your project' ),
            Field::make( 'text', 'header_cta_url', __( 'Header CTA URL', 'alumni' ) ),
            Field::make( 'complex', 'features', __( 'Features List', 'alumni' ) )
                ->set_layout( 'tabbed-horizontal' )
                ->add_fields( [
                    Field::make( 'text', 'name', __( 'Feature Name', 'alumni' ) ),
                    Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) ),
                    Field::make( 'text', 'button_label', __( 'Button Label', 'alumni' ) )->set_default_value( 'View details' ),
                    Field::make( 'text', 'button_url', __( 'Button URL', 'alumni' ) ),
                    Field::make( 'image', 'image', __( 'Image', 'alumni' ) )->set_value_type( 'url' ),
                    
                    Field::make( 'text', 'point_1_title', __( 'Point 1 Title', 'alumni' ) ),
                    Field::make( 'textarea', 'point_1_text', __( 'Point 1 Detail', 'alumni' ) ),
                    
                    Field::make( 'text', 'point_2_title', __( 'Point 2 Title', 'alumni' ) ),
                    Field::make( 'textarea', 'point_2_text', __( 'Point 2 Detail', 'alumni' ) ),
                    
                    Field::make( 'text', 'point_3_title', __( 'Point 3 Title', 'alumni' ) ),
                    Field::make( 'textarea', 'point_3_text', __( 'Point 3 Detail', 'alumni' ) ),
                    
                    Field::make( 'text', 'point_4_title', __( 'Point 4 Title', 'alumni' ) ),
                    Field::make( 'textarea', 'point_4_text', __( 'Point 4 Detail', 'alumni' ) ),
                ] )
        ] )
        ->set_icon('layout')
        ->set_keywords([__('Riseo Product Feature Detail Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Product Feature Detail section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),
        

        // Riseo About Hero
        Block::make( __( 'Riseo About Hero', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'nav_label_1', __( 'Nav Label 1', 'alumni' ) )->set_default_value( 'Home' ),
            Field::make( 'text', 'nav_url_1', __( 'Nav URL 1', 'alumni' ) )->set_default_value( '/' ),
            Field::make( 'text', 'nav_label_2', __( 'Nav Label 2', 'alumni' ) )->set_default_value( 'About Us' ),
            Field::make( 'text', 'heading', __( 'Heading', 'alumni' ) )->set_default_value( 'We\'re RISEO' ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( 'Our team is here to help you turn ideas into scalable digital products. Reach out and let\'s start the conversation.' ),
            Field::make( 'image', 'team_image', __( 'Team Image', 'alumni' ) )->set_value_type( 'url' ),
        ] )
        ->set_icon('admin-users')
        ->set_keywords([__('Riseo About Hero Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Hero section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),


        // Riseo About Mission
        Block::make( __( 'Riseo About Mission', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'mission_text', __( 'Mission Text', 'alumni' ) )
                ->set_default_value( 'We\'re are a team of engineers and visionaries bringing the dream of everyday flight to life through world-class designing and technology' ),
            
            Field::make( 'text', 'stat_1_label', __( 'Stat 1 Label', 'alumni' ) )->set_default_value( 'Successful Projects' ),
            Field::make( 'text', 'stat_1_value', __( 'Stat 1 Value', 'alumni' ) )->set_default_value( '15K' ),
            
            Field::make( 'text', 'stat_2_label', __( 'Stat 2 Label', 'alumni' ) )->set_default_value( 'Awards' ),
            Field::make( 'text', 'stat_2_value', __( 'Stat 2 Value', 'alumni' ) )->set_default_value( '16' ),
            
            Field::make( 'text', 'stat_3_label', __( 'Stat 3 Label', 'alumni' ) )->set_default_value( 'Industries Served' ),
            Field::make( 'text', 'stat_3_value', __( 'Stat 3 Value', 'alumni' ) )->set_default_value( '20' ),
            
            Field::make( 'text', 'stat_4_label', __( 'Stat 4 Label', 'alumni' ) )->set_default_value( 'Years of Experience' ),
            Field::make( 'text', 'stat_4_value', __( 'Stat 4 Value', 'alumni' ) )->set_default_value( '12' ),
        ] )
        ->set_icon('awards')
        ->set_keywords([__('Riseo About Mission Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Mission section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        // Riseo About Story
        Block::make( __( 'Riseo About Story', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'Where It All Began: The Story Behind Our Team and Vision' ),
            Field::make( 'image', 'image', __( 'Story Image', 'alumni' ) )->set_value_type( 'url' ),
            
            Field::make( 'text', 'step_1_title', __( 'Step 1 Title', 'alumni' ) )->set_default_value( 'Product Studio Model' ),
            Field::make( 'textarea', 'step_1_description', __( 'Step 1 Description', 'alumni' ) )->set_default_value( 'Focused entirely on in-house product development' ),
            
            Field::make( 'text', 'step_2_title', __( 'Step 2 Title', 'alumni' ) )->set_default_value( 'Multiple Products' ),
            Field::make( 'textarea', 'step_2_description', __( 'Step 2 Description', 'alumni' ) )->set_default_value( 'Currently in active development and refinement' ),
            
            Field::make( 'text', 'step_3_title', __( 'Step 3 Title', 'alumni' ) )->set_default_value( 'Launch-First Approach' ),
            Field::make( 'textarea', 'step_3_description', __( 'Step 3 Description', 'alumni' ) )->set_default_value( 'Built with testing, validation and release in mind' ),
            
            Field::make( 'text', 'step_4_title', __( 'Step 4 Title', 'alumni' ) )->set_default_value( 'Backed by Notionhive' ),
            Field::make( 'textarea', 'step_4_description', __( 'Step 4 Description', 'alumni' ) )->set_default_value( 'Supported by an experienced digital team' ),
        ] )
        ->set_icon('media-document')
        ->set_keywords([__('Riseo About Story Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Story section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        

        // Riseo About Leaders
        Block::make( __( 'Riseo About Leaders', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'Meet Our RISEO Leaders' ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( 'The principles that guide our product development and launch processes.' ),
            
            // Leader 1
            Field::make( 'text', 'leader_1_name', __( 'Leader 1 Name', 'alumni' ) )->set_default_value( 'Affan Mahmud Chowdhury' ),
            Field::make( 'text', 'leader_1_role', __( 'Leader 1 Role', 'alumni' ) )->set_default_value( 'Chief Executive Officer' ),
            Field::make( 'image', 'leader_1_image', __( 'Leader 1 Photo', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'textarea', 'leader_1_desc', __( 'Leader 1 Biography', 'alumni' ) )
                ->set_default_value( 'Check out our new property utilities setup! It features advanced property lifts for easy access, a dependable' ),

            // Leader 2
            Field::make( 'text', 'leader_2_name', __( 'Leader 2 Name', 'alumni' ) )->set_default_value( 'Tareq Bin Ali' ),
            Field::make( 'text', 'leader_2_role', __( 'Leader 2 Role', 'alumni' ) )->set_default_value( 'Director & COO' ),
            Field::make( 'image', 'leader_2_image', __( 'Leader 2 Photo', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'textarea', 'leader_2_desc', __( 'Leader 2 Biography', 'alumni' ) )
                ->set_default_value( 'Check out our new property utilities setup! It features advanced property lifts for easy access, a dependable' ),

            // Leader 3
            Field::make( 'text', 'leader_3_name', __( 'Leader 3 Name', 'alumni' ) )->set_default_value( 'Shahriar Sajib' ),
            Field::make( 'text', 'leader_3_role', __( 'Leader 3 Role', 'alumni' ) )->set_default_value( 'Senior PM' ),
            Field::make( 'image', 'leader_3_image', __( 'Leader 3 Photo', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'textarea', 'leader_3_desc', __( 'Leader 3 Biography', 'alumni' ) )
                ->set_default_value( 'Check out our new property utilities setup! It features advanced property lifts for easy access, a dependable' ),

            // Leader 4
            Field::make( 'text', 'leader_4_name', __( 'Leader 4 Name', 'alumni' ) )->set_default_value( 'Rahatil Ashikin Niloy' ),
            Field::make( 'text', 'leader_4_role', __( 'Leader 4 Role', 'alumni' ) )->set_default_value( 'Project Manager' ),
            Field::make( 'image', 'leader_4_image', __( 'Leader 4 Photo', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'textarea', 'leader_4_desc', __( 'Leader 4 Biography', 'alumni' ) )
                ->set_default_value( 'Check out our new property utilities setup! It features advanced property lifts for easy access, a dependable' ),
        ] )
        ->set_icon('groups')
        ->set_keywords([__('Riseo About Leaders Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Leaders section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        

        // Riseo About Values
        Block::make( __( 'Riseo About Values', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'Our values is what makes us different from other traditional agency' ),
            
            // Value 1
            Field::make( 'text', 'value_1_title', __( 'Value 1 Title', 'alumni' ) )->set_default_value( 'Launch with purpose' ),
            Field::make( 'textarea', 'value_1_description', __( 'Value 1 Description', 'alumni' ) )
                ->set_default_value( 'Every product launch is strategically planned and executed for maximum impact.' ),
            
            // Value 2
            Field::make( 'text', 'value_2_title', __( 'Value 2 Title', 'alumni' ) )->set_default_value( 'Refined execution' ),
            Field::make( 'textarea', 'value_2_description', __( 'Value 2 Description', 'alumni' ) )
                ->set_default_value( 'Every product launch is strategically planned and executed for maximum impact.' ),
            
            // Value 3
            Field::make( 'text', 'value_3_title', __( 'Value 3 Title', 'alumni' ) )->set_default_value( 'Built to scale' ),
            Field::make( 'textarea', 'value_3_description', __( 'Value 3 Description', 'alumni' ) )
                ->set_default_value( 'Every product launch is strategically planned and executed for maximum impact.' ),
        ] )
        ->set_icon('star-filled')
        ->set_keywords([__('Riseo About Values Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Values section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),
        

        // Riseo About Culture
        Block::make( __( 'Riseo About Culture', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'textarea', 'title', __( 'Title', 'alumni' ) )
                ->set_default_value( 'At Riseo, it\'s all about our people and what makes their work life special.' ),
            Field::make( 'text', 'btn_text', __( 'Button Text', 'alumni' ) )
                ->set_default_value( 'Life at Riseo' ),
            Field::make( 'text', 'btn_url', __( 'Button URL', 'alumni' ) )
                ->set_default_value( '#' ),
            Field::make( 'image', 'image_1', __( 'Culture Image 1', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'image', 'image_2', __( 'Culture Image 2', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'image', 'image_3', __( 'Culture Image 3', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'image', 'image_4', __( 'Culture Image 4', 'alumni' ) )->set_value_type( 'url' ),
            Field::make( 'image', 'image_5', __( 'Culture Image 5', 'alumni' ) )->set_value_type( 'url' ),
        ] )
        ->set_icon('format-gallery')
        ->set_keywords([__('Riseo About Culture Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo About Culture section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),



        // Riseo Product Hero
        Block::make( __( 'Riseo Product Details Hero', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'breadcrumb_parent', __( 'Breadcrumb Parent', 'alumni' ) )->set_default_value( 'Products' ),
            Field::make( 'text', 'breadcrumb_child', __( 'Breadcrumb Child', 'alumni' ) )->set_default_value( 'RisoBuddy' ),
            Field::make( 'textarea', 'heading', __( 'Heading', 'alumni' ) )
                ->set_default_value( 'Your smart companion for work and productivity' ),
            Field::make( 'text', 'cta_text', __( 'CTA Text', 'alumni' ) )->set_default_value( 'Start your project' ),
            Field::make( 'text', 'cta_url', __( 'CTA URL', 'alumni' ) )->set_default_value( '#' ),
            Field::make( 'text', 'video_url', __( 'Video URL', 'alumni' ) )
                ->set_default_value( 'https://res.cloudinary.com/dghnrntnn/video/upload/GettyImages-1367821159_fgq0mf.mp4' ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( 'AI-powered chatbot SaaS platform that automates customer support through intelligent, FAQ-driven conversations.' ),
            Field::make( 'text', 'feature_1', __( 'Feature 1', 'alumni' ) )->set_default_value( 'AI-Powered FAQ Chatbot' ),
            Field::make( 'text', 'feature_2', __( 'Feature 2', 'alumni' ) )->set_default_value( 'Easy Website Integration' ),
            Field::make( 'text', 'feature_3', __( 'Feature 3', 'alumni' ) )->set_default_value( 'Multi-Tenant SaaS Platform' ),
            Field::make( 'image', 'main_image', __( 'Main Preview Image', 'alumni' ) )->set_value_type( 'url' ),
        ] )
        ->set_icon('awards')
        ->set_keywords([__('Riseo Product Hero Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Product Hero section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),

        

        // Riseo Contact Hero
        Block::make( __( 'Riseo Contact Hero', 'alumni' ) )
        ->set_category( 'alumni', __( 'Alumni', 'alumni' ), 'cover-image' )
        ->add_fields( [
            Field::make( 'text', 'heading', __( 'Heading', 'alumni' ) )
                ->set_default_value( "Let's build something great together" ),
            Field::make( 'textarea', 'description', __( 'Description', 'alumni' ) )
                ->set_default_value( "Our team is here to help you turn ideas into scalable digital products. Reach out and let's start the conversation." ),
            Field::make( 'text', 'email', __( 'Email', 'alumni' ) )
                ->set_default_value( 'hello@riseo.com' ),
            Field::make( 'text', 'phone', __( 'Phone', 'alumni' ) )
                ->set_default_value( '+1-613-262-5809' ),
            Field::make( 'text', 'facebook_url', __( 'Facebook URL', 'alumni' ) )
                ->set_default_value( '#' ),
            Field::make( 'text', 'x_url', __( 'X URL', 'alumni' ) )
                ->set_default_value( '#' ),
            Field::make( 'text', 'linkedin_url', __( 'LinkedIn URL', 'alumni' ) )
                ->set_default_value( '#' ),
        ] )
        ->set_icon('admin-comments')
        ->set_keywords([__('Riseo Contact Hero Custom Block', 'alumni')])
        ->set_description(__('Custom Block for Riseo Contact Hero section', 'alumni'))
        ->set_render_callback(function ($fields, $attributes, $inner_blocks) {}),
    );


    // Theme Options


}