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

/* @costs/config.html.twig */
class __TwigTemplate_3d3534b742e5bff03d2410550265618f extends Template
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
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@costs/config.html.twig", 35)->unwrap();
        // line 36
        $macros["buttons"] = $this->macros["buttons"] = $this->loadTemplate("components/form/buttons.html.twig", "@costs/config.html.twig", 36)->unwrap();
        // line 37
        yield "
";
        // line 38
        $context["no_header"] = ((array_key_exists("no_header", $context)) ? (Twig\Extension\CoreExtension::default(($context["no_header"] ?? null), ( !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isNewItem", [], "method", false, false, false, 38) &&  !((CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", true, true, false, 38)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", false, false, false, 38), false)) : (false))))) : (( !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isNewItem", [], "method", false, false, false, 38) &&  !((CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", true, true, false, 38)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", false, false, false, 38), false)) : (false)))));
        // line 39
        $context["bg"] = "";
        // line 40
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isDeleted", [], "method", false, false, false, 40)) {
            // line 41
            $context["bg"] = "asset-deleted";
        }
        // line 43
        yield "
<div class=\"asset ";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["bg"] ?? null), "html", null, true);
        yield "\">

    ";
        // line 46
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/form/header.html.twig", ["in_twig" => true, "no_header" => true]);
        yield "
    ";
        // line 47
        $context["params"] = (($context["params"]) ?? ([]));
        // line 48
        yield "
    <div class=\"card-body d-flex flex-wrap\">
        <div class=\"col-12 col-xxl-12 flex-column\">
            <div class=\"d-flex flex-row flex-wrap flex-xl-nowrap\">
                <div class=\"row flex-row align-items-start flex-grow-1\">
                    <div class=\"row flex-row\">
                        <input type=\"hidden\" name=\"_glpi_csrf_token\" value=\"";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Session::getNewCSRFToken(), "html", null, true);
        yield "\" />
                        <input type=\"hidden\" name=\"id\" value=\"";
        // line 55
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 55)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["id"] ?? null) : null), "html", null, true);
        yield "\" />

                        <div class=\"d-flex flex-wrap\">

                            ";
        // line 59
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isfield", ["taskdescription"], "method", false, false, false, 59)) {
            // line 60
            yield "                            ";
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["taskdescription", (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source,             // line 62
($context["item"] ?? null), "fields", [], "any", false, false, false, 62)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["taskdescription"] ?? null) : null), __("Add task description on cost", "cost")], 60, $context, $this->getSourceContext());
            // line 64
            yield "
                            ";
        }
        // line 66
        yield "
                        </div>

                    </div> ";
        // line 70
        yield "                </div> ";
        // line 71
        yield "            </div> ";
        // line 72
        yield "        </div> ";
        // line 73
        yield "    </div> ";
        // line 74
        yield "
    ";
        // line 75
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/form/buttons.html.twig");
        yield "
</div>";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@costs/config.html.twig";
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
        return array (  116 => 75,  113 => 74,  111 => 73,  109 => 72,  107 => 71,  105 => 70,  100 => 66,  96 => 64,  94 => 62,  92 => 60,  90 => 59,  83 => 55,  79 => 54,  71 => 48,  69 => 47,  65 => 46,  60 => 44,  57 => 43,  54 => 41,  52 => 40,  50 => 39,  48 => 38,  45 => 37,  43 => 36,  41 => 35,  38 => 34,);
    }

    public function getSourceContext()
    {
        return new Source("", "@costs/config.html.twig", "/var/www/html/glpi/marketplace/costs/templates/config.html.twig");
    }
}
