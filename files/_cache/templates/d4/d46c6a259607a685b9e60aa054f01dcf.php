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

/* @pdf/config.html.twig */
class __TwigTemplate_4faf42e3b41a67b3ab535480363a18fb extends Template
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
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@pdf/config.html.twig", 31)->unwrap();
        // line 32
        yield "
";
        // line 33
        $context["candel"] = false;
        // line 34
        yield "
";
        // line 35
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["currency",         // line 37
($context["selected_currency"] ?? null),         // line 38
($context["currency_options"] ?? null), __("Choose your international currency", "pdf")], 35, $context, $this->getSourceContext());
        // line 40
        yield "

<input type=\"hidden\" id=\"use_branding_logo_hidden\" name=\"use_branding_logo\" value=\"";
        // line 42
        yield (((($context["use_branding_logo"] ?? null) && ($context["is_branding_active"] ?? null))) ? (1) : (0));
        yield "\" />
<div class=\"form-field row align-items-center col-12 col-sm-6  mb-2\">
    <label class=\"col-form-label col-xxl-5 text-xxl-end \">
        <span class=\"d-inline-flex align-items-center\">
            <span>";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Use logo from Branding plugin", "pdf"), "html", null, true);
        yield "</span>
        </span>
    </label>
    <div class =\"col-1 field-container\">
        ";
        // line 50
        if (($context["is_branding_active"] ?? null)) {
            // line 51
            yield "            <label class=\"form-switch mt-1\" style=\"padding-left: 1rem;\"
                data-bs-toggle=\"tooltip\" data-bs-placement=\"bottom\" data-bs-trigger=\"hover\"
                title=\"";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("The logo will be used in the header of generated PDFs.", "pdf"), "html", null, true);
            yield "\">
                <input type=\"checkbox\" class=\"form-check-input ms-0 me-1 mt-0\" id=\"use_branding_logo_checkbox\"
                    ";
            // line 55
            yield ((($context["use_branding_logo"] ?? null)) ? ("checked") : (""));
            yield " />
            </label>
            <script>
                document.getElementById(\"use_branding_logo_checkbox\").addEventListener(\"change\", function () {
                    document.getElementById(\"use_branding_logo_hidden\").value = this.checked ? 1 : 0;
                });
            </script>
        ";
        } else {
            // line 63
            yield "            <label class=\"form-switch mt-1\" style=\"padding-left: 1rem;\"
                data-bs-toggle=\"tooltip\" data-bs-placement=\"bottom\" data-bs-trigger=\"hover\"
                title=\"";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("The Branding plugin is either disabled, missing, or its version is below 3.0.0.", "pdf"), "html", null, true);
            yield "\">
                <input type=\"checkbox\" class=\"form-check-input ms-0 me-1 mt-0\" disabled />
            </label>
        ";
        }
        // line 69
        yield "    </div>
</div>

";
        // line 72
        yield CoreExtension::callMacro($macros["fields"], "macro_textareaField", ["add_text",         // line 74
($context["add_text"] ?? null), __("Text to add at the end of the PDF generation", "pdf"), ["rows" => 5, "style" => "width:95%"]], 72, $context, $this->getSourceContext());
        // line 80
        yield "
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@pdf/config.html.twig";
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
        return array (  114 => 80,  112 => 74,  111 => 72,  106 => 69,  99 => 65,  95 => 63,  84 => 55,  79 => 53,  75 => 51,  73 => 50,  66 => 46,  59 => 42,  55 => 40,  53 => 38,  52 => 37,  51 => 35,  48 => 34,  46 => 33,  43 => 32,  41 => 31,  38 => 30,);
    }

    public function getSourceContext()
    {
        return new Source("", "@pdf/config.html.twig", "/var/www/html/glpi/marketplace/pdf/templates/config.html.twig");
    }
}
