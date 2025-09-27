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

/* @onetimesecret/link.html.twig */
class __TwigTemplate_ad7208dd18a812cee31c753fbe914c95 extends Template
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
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@onetimesecret/link.html.twig", 31)->unwrap();
        // line 32
        $context["field_options"] = ["field_class" => "col-12"];
        // line 35
        yield "
<form name=\"documentitem_form";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield "\" id=\"documentitem_form";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield "\" method=\"post\" action=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["action"] ?? null), "html", null, true);
        yield "\" enctype=\"multipart/form-data\" class=\"d-flex flex-column\">
    <input type=\"hidden\" name=\"_glpi_csrf_token\" value=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Session::getNewCSRFToken(), "html", null, true);
        yield "\" />
    <input type='hidden' name='entities_id' value=\"";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["entity"] ?? null), "html", null, true);
        yield "\" />
    ";
        // line 40
        yield "    <input type='hidden' name='itemtype' value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "getType", [], "method", false, false, false, 40), "html", null, true);
        yield "\" />
    <input type='hidden' name='items_id' value=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "getID", [], "method", false, false, false, 41), "html", null, true);
        yield "\" />
    <input type='hidden' name='tickets_id' value=\"";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "getID", [], "method", false, false, false, 42), "html", null, true);
        yield "\" />

    <div class=\"mb-3\">
        <label class=\"col-form-label\">";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Create a secret", "onetimesecret"), "html", null, true);
        yield "</label>

        ";
        // line 47
        yield CoreExtension::callMacro($macros["fields"], "macro_passwordField", ["password", "", __("Secret", "onetimesecret"), Twig\Extension\CoreExtension::merge(        // line 51
($context["field_options"] ?? null), ["clearable" => false])], 47, $context, $this->getSourceContext());
        // line 52
        yield "

        ";
        // line 54
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["lifetime",         // line 56
($context["lifetime"] ?? null),         // line 57
($context["possible_values"] ?? null), __("Secret lifetime", "onetimesecret"),         // line 59
($context["field_options"] ?? null)], 54, $context, $this->getSourceContext());
        // line 60
        yield "

        <label class=\"col-form-label\">";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Optional parameter", "onetimesecret"), "html", null, true);
        yield "</label>

        ";
        // line 64
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["passphrase", "", __("Passphrase", "onetimesecret"),         // line 68
($context["field_options"] ?? null)], 64, $context, $this->getSourceContext());
        // line 69
        yield "
    </div>

    <div class=\"d-flex justify-content-center card-footer mx-n3 mb-n3\">
        <div class=\"input-group\">
            <button type=\"submit\" name='add' class=\"btn\"
                style=\"background-color:#DD4A22;color:white;\">";
        // line 75
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Send"), "html", null, true);
        yield "</button>
        </div>
    </div>
</form>";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@onetimesecret/link.html.twig";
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
        return array (  116 => 75,  108 => 69,  106 => 68,  105 => 64,  100 => 62,  96 => 60,  94 => 59,  93 => 57,  92 => 56,  91 => 54,  87 => 52,  85 => 51,  84 => 47,  79 => 45,  73 => 42,  69 => 41,  64 => 40,  60 => 38,  56 => 37,  48 => 36,  45 => 35,  43 => 32,  41 => 31,  38 => 30,);
    }

    public function getSourceContext()
    {
        return new Source("", "@onetimesecret/link.html.twig", "/var/www/html/glpi/marketplace/onetimesecret/templates/link.html.twig");
    }
}
