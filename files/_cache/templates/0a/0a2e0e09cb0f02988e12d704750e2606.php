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

/* @costs/billable_dropdown.html.twig */
class __TwigTemplate_ddcba696834abb454978237031c7052c extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 34
        yield "
";
        // line 35
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@costs/billable_dropdown.html.twig", 35)->unwrap();
        // line 36
        yield "
<div id=\"billeable_dropdown\">

    ";
        // line 39
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["cost_billable",         // line 41
($context["billable"] ?? null), __("Billable", "cost"),         // line 43
($context["options"] ?? null)], 39, $context, $this->getSourceContext());
        // line 44
        yield "

</div>";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@costs/billable_dropdown.html.twig";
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
        return array (  52 => 44,  50 => 43,  49 => 41,  48 => 39,  43 => 36,  41 => 35,  38 => 34,);
    }

    public function getSourceContext()
    {
        return new Source("", "@costs/billable_dropdown.html.twig", "/var/www/html/glpi/marketplace/costs/templates/billable_dropdown.html.twig");
    }
}
