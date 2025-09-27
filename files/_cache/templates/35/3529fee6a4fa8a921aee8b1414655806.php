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

/* @onetimesecret/config.html.twig */
class __TwigTemplate_70f1827749c8cda57aed6644460f3d20 extends Template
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
        // line 30
        yield "
";
        // line 31
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@onetimesecret/config.html.twig", 31)->unwrap();
        // line 32
        $macros["buttons"] = $this->macros["buttons"] = $this->loadTemplate("components/form/buttons.html.twig", "@onetimesecret/config.html.twig", 32)->unwrap();
        // line 33
        yield "
";
        // line 34
        $context["no_header"] = ((array_key_exists("no_header", $context)) ? (Twig\Extension\CoreExtension::default(($context["no_header"] ?? null), ( !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isNewItem", [], "method", false, false, false, 34) &&  !((CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", false, false, false, 34), false)) : (false))))) : (( !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isNewItem", [], "method", false, false, false, 34) &&  !((CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", true, true, false, 34)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["_get"] ?? null), "_in_modal", [], "any", false, false, false, 34), false)) : (false)))));
        // line 35
        $context["bg"] = "";
        // line 36
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isDeleted", [], "method", false, false, false, 36)) {
            // line 37
            $context["bg"] = "asset-deleted";
        }
        // line 39
        yield "
<div class=\"asset ";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["bg"] ?? null), "html", null, true);
        yield "\">

    ";
        // line 42
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/form/header.html.twig", ["in_twig" => true, "no_header" => true]);
        yield "
    ";
        // line 43
        $context["params"] = (($context["params"]) ?? ([]));
        // line 44
        yield "    ";
        $context["field_options"] = [];
        // line 45
        yield "
    <div class=\"card-body d-flex flex-wrap\">
        <div class=\"col-12 col-xxl-12 flex-column\">
            <div class=\"d-flex flex-row flex-wrap flex-xl-nowrap\">
                <div class=\"row flex-row align-items-start flex-grow-1\">
                    <div class=\"row flex-row\">
                        <input type=\"hidden\" name=\"_glpi_csrf_token\" value=\"";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Session::getNewCSRFToken(), "html", null, true);
        yield "\" />
                        <input type=\"hidden\" name=\"id\" value=\"";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 52)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["id"] ?? null) : null), "html", null, true);
        yield "\" />

                        ";
        // line 54
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isfield", ["server"], "method", false, false, false, 54)) {
            // line 55
            yield "                        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["server", (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source,             // line 57
($context["item"] ?? null), "fields", [], "any", false, false, false, 57)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["server"] ?? null) : null), __("Server"),             // line 59
($context["field_options"] ?? null)], 55, $context, $this->getSourceContext());
            // line 60
            yield "
                        ";
        }
        // line 62
        yield "
                        ";
        // line 63
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isfield", ["email"], "method", false, false, false, 63)) {
            // line 64
            yield "                        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["email", (($__internal_compile_2 = CoreExtension::getAttribute($this->env, $this->source,             // line 66
($context["item"] ?? null), "fields", [], "any", false, false, false, 66)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["email"] ?? null) : null), __("Email"),             // line 68
($context["field_options"] ?? null)], 64, $context, $this->getSourceContext());
            // line 69
            yield "
                        ";
        }
        // line 71
        yield "
                        ";
        // line 72
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isField", ["apikey"], "method", false, false, false, 72)) {
            // line 73
            yield "                        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_passwordField", ["apikey", (($__internal_compile_3 = CoreExtension::getAttribute($this->env, $this->source,             // line 75
($context["item"] ?? null), "fields", [], "any", false, false, false, 75)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["apikey"] ?? null) : null), __("API key", "onetimesecret"),             // line 77
($context["field_options"] ?? null)], 73, $context, $this->getSourceContext());
            // line 78
            yield "
                        ";
        }
        // line 80
        yield "
                        <div class=\"hr-text\">
                            <i class=\"fa fa-stopwatch\"></i>
                            <span>";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Lifetime", "onetimesecret"), "html", null, true);
        yield "</span>
                        </div>

                        ";
        // line 86
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isField", ["lifetime"], "method", false, false, false, 86)) {
            // line 87
            yield "                        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["lifetime", (($__internal_compile_4 = CoreExtension::getAttribute($this->env, $this->source,             // line 89
($context["item"] ?? null), "fields", [], "any", false, false, false, 89)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["lifetime"] ?? null) : null),             // line 90
($context["lifetimes"] ?? null), __("Secret lifetime", "onetimesecret"),             // line 92
($context["field_options"] ?? null)], 87, $context, $this->getSourceContext());
            // line 93
            yield "
                        ";
        }
        // line 95
        yield "
                    </div> ";
        // line 97
        yield "                </div> ";
        // line 98
        yield "            </div> ";
        // line 99
        yield "        </div> ";
        // line 100
        yield "    </div> ";
        // line 101
        yield "
    ";
        // line 102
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
        return "@onetimesecret/config.html.twig";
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
        return array (  167 => 102,  164 => 101,  162 => 100,  160 => 99,  158 => 98,  156 => 97,  153 => 95,  149 => 93,  147 => 92,  146 => 90,  145 => 89,  143 => 87,  141 => 86,  135 => 83,  130 => 80,  126 => 78,  124 => 77,  123 => 75,  121 => 73,  119 => 72,  116 => 71,  112 => 69,  110 => 68,  109 => 66,  107 => 64,  105 => 63,  102 => 62,  98 => 60,  96 => 59,  95 => 57,  93 => 55,  91 => 54,  86 => 52,  82 => 51,  74 => 45,  71 => 44,  69 => 43,  65 => 42,  60 => 40,  57 => 39,  54 => 37,  52 => 36,  50 => 35,  48 => 34,  45 => 33,  43 => 32,  41 => 31,  38 => 30,);
    }

    public function getSourceContext()
    {
        return new Source("", "@onetimesecret/config.html.twig", "/var/www/html/glpi/marketplace/onetimesecret/templates/config.html.twig");
    }
}
