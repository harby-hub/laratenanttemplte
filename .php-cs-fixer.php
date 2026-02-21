<?php

$finder = PhpCsFixer\Finder::create()
    ->in([
        __DIR__ . '/app',
        __DIR__ . '/config',
        __DIR__ . '/database',
        __DIR__ . '/routes',
    ])
    ->name('*.php')
    ->notName('*.blade.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12' => false,

        // Basic rules
        'array_syntax' => ['syntax' => 'short'],
        'binary_operator_spaces' => [
            'default' => 'single_space',
            'operators' => [
                '=>' => 'single_space',
                '=' => 'single_space',
            ]
        ],
        'blank_line_after_namespace' => true,
        'blank_line_after_opening_tag' => true,
        'blank_line_before_statement' => false,
        'braces' => [
            'allow_single_line_closure' => false,
            'position_after_functions_and_oop_constructs' => 'same',
            'position_after_control_structures' => 'same',
            'position_after_anonymous_constructs' => 'same',
        ],
        'cast_spaces' => ['space' => 'single'],
        'class_attributes_separation' => false,
        'class_definition' => [
            'single_line' => false,
            'space_before_parenthesis' => true,
        ],
        'concat_space' => ['spacing' => 'one'],
        'constant_case' => ['case' => 'lower'],
        'declare_equal_normalize' => ['space' => 'none'],
        'elseif' => false,
        'encoding' => true,
        'full_opening_tag' => true,
        'function_declaration' => [
            'closure_function_spacing' => 'one',
        ],
        'indentation_type' => true,
        'line_ending' => true,
        'lowercase_keywords' => true,
        'method_argument_space' => [
            'on_multiline' => 'ensure_fully_multiline',
            'keep_multiple_spaces_after_comma' => false,
            'after_heredoc' => false,
        ],
        'no_blank_lines_after_class_opening' => false,
        'no_blank_lines_after_phpdoc' => false,
        'no_closing_tag' => true,
        'no_extra_blank_lines' => false,
        'no_spaces_after_function_name' => false,
        'no_spaces_inside_parenthesis' => false,
        'spaces_inside_parentheses' => ['space' => 'single'],
        'no_trailing_whitespace' => true,
        'no_trailing_whitespace_in_comment' => false,
        'no_unused_imports' => true,
        'no_whitespace_in_blank_line' => false,
        'ordered_imports' => ['sort_algorithm' => 'alpha'],
        'return_type_declaration' => ['space_before' => 'one'],
        'short_scalar_cast' => true,
        'single_blank_line_at_eof' => true,
        'single_class_element_per_statement' => false,
        'single_import_per_statement' => true,
        'single_line_after_imports' => true,
        'single_quote' => false,
        'space_after_semicolon' => ['remove_in_empty_for_expressions' => false],
        'switch_case_semicolon_to_colon' => true,
        'switch_case_space' => true,
        'ternary_operator_spaces' => true,
        'trailing_comma_in_multiline' => false,
        'trim_array_spaces' => true,
        'unary_operator_spaces' => false,
        'visibility_required' => false,
        'whitespace_after_comma_in_array' => true,
        'no_whitespace_before_comma_in_array' => false,

        // Custom spacing rules to match velentsAgents style
        'binary_operator_spaces' => [
            'default' => 'single_space',
        ],
        'no_spaces_around_offset' => false,
        'object_operator_without_whitespace' => false,

        // Type hints
        'fully_qualified_strict_types' => false,
        'no_leading_import_slash' => true,

        // Comments
        'single_line_comment_style' => false,
        'multiline_comment_opening_closing' => false,

        // Control structures
        'control_structure_continuation_position' => ['position' => 'same_line'],
        'no_alternative_syntax' => false,

        // Functions
        'lambda_not_used_import' => false,
        'method_chaining_indentation' => false,

        // Arrays
        'array_indentation' => false,
        'normalize_index_brace' => false,
    ])
    ->setFinder($finder)
    ->setLineEnding("\n")
    ->setIndent("    ")
    ->setRiskyAllowed(false);
