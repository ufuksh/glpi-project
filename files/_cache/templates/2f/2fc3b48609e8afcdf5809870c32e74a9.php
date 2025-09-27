<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* @childticketmanager/config.html.twig */
class __TwigTemplate_baa5138ff51f7aa8cbc787588160bcfa extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'config_fields' => [$this, 'block_config_fields'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 1
        return "pages/setup/general/base_form.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@childticketmanager/config.html.twig", 2)->unwrap();
        // line 4
        $context["field_options"] = ["full_width" => true];
        // line 1
        $this->parent = $this->loadTemplate("pages/setup/general/base_form.html.twig", "@childticketmanager/config.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 8
    public function block_config_fields($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 9
        yield "
";
        // line 10
        yield CoreExtension::callMacro($macros["fields"], "macro_largeTitle", [__("Child Tickets Manager", "childticketmanager"), "fa fa-link", true], 10, $context, $this->getSourceContext());
        yield "
";
        // line 11
        yield CoreExtension::callMacro($macros["fields"], "macro_hiddenField", ["config_context", ($context["config_context"] ?? null), "", ["no_label" => true]], 11, $context, $this->getSourceContext());
        yield "
<div class=\"row ps-4\">
    ";
        // line 13
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["childticketmanager_close_child", (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_config"] ?? null), "childticketmanager_close_child", [], "array", true, true, false, 13) &&  !(null === (($__internal_compile_0 = ($context["current_config"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["childticketmanager_close_child"] ?? null) : null)))) ? ((($__internal_compile_1 = ($context["current_config"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["childticketmanager_close_child"] ?? null) : null)) : (false)), __("Close child tickets when parent is closed", "childticketmanager"), ($context["field_options"] ?? null)], 13, $context, $this->getSourceContext());
        yield "
    ";
        // line 14
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["childticketmanager_resolve_child", (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_config"] ?? null), "childticketmanager_resolve_child", [], "array", true, true, false, 14) &&  !(null === (($__internal_compile_2 = ($context["current_config"] ?? null)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["childticketmanager_resolve_child"] ?? null) : null)))) ? ((($__internal_compile_3 = ($context["current_config"] ?? null)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["childticketmanager_resolve_child"] ?? null) : null)) : (false)), __("Solve child tickets when parent is solved", "childticketmanager"), ($context["field_options"] ?? null)], 14, $context, $this->getSourceContext());
        yield "
    ";
        // line 15
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["childticketmanager_display_tmpl_link", (((CoreExtension::getAttribute($this->env, $this->source, ($context["current_config"] ?? null), "childticketmanager_display_tmpl_link", [], "array", true, true, false, 15) &&  !(null === (($__internal_compile_4 = ($context["current_config"] ?? null)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["childticketmanager_display_tmpl_link"] ?? null) : null)))) ? ((($__internal_compile_5 = ($context["current_config"] ?? null)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["childticketmanager_display_tmpl_link"] ?? null) : null)) : (false)), __("Show link to template", "childticketmanager"), ($context["field_options"] ?? null)], 15, $context, $this->getSourceContext());
        yield "
</div>

";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@childticketmanager/config.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  76 => 15,  72 => 14,  68 => 13,  63 => 11,  59 => 10,  56 => 9,  52 => 8,  47 => 1,  45 => 4,  43 => 2,  36 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@childticketmanager/config.html.twig", "/var/www/html/glpi/marketplace/childticketmanager/templates/config.html.twig");
    }
}
