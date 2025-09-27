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

/* @yagp/config.html.twig */
class __TwigTemplate_c08d8f42edf104919208b67f9c66affb extends Template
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
        // line 29
        yield "
";
        // line 30
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@yagp/config.html.twig", 30)->unwrap();
        // line 31
        $macros["buttons"] = $this->macros["buttons"] = $this->loadTemplate("components/form/buttons.html.twig", "@yagp/config.html.twig", 31)->unwrap();
        // line 32
        yield "
";
        // line 33
        if ( !array_key_exists("options", $context)) {
            // line 34
            $context["options"] = [];
        }
        // line 36
        yield "
";
        // line 37
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/form/header.html.twig", ["in_twig" => true, "no_header" => true]);
        yield "

<div class=\"row\">
    <div class=\"row ps-4\">

        <div class=\"hr-text\">
            <i class=\"ti ti-layout-kanban\"></i>
            <span>";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Ticket enhancements"), "html", null, true);
        yield "</span>
        </div>

        ";
        // line 47
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["gototicket", (($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source,         // line 49
($context["item"] ?? null), "fields", [], "any", false, false, false, 49)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["gototicket"] ?? null) : null), __("Display an input to quickly access a ticket", "yagp"),         // line 51
($context["options"] ?? null)], 47, $context, $this->getSourceContext());
        // line 52
        yield "

        ";
        // line 54
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["blockdate", (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source,         // line 56
($context["item"] ?? null), "fields", [], "any", false, false, false, 56)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["blockdate"] ?? null) : null), __("Block opening date", "yagp"),         // line 58
($context["options"] ?? null)], 54, $context, $this->getSourceContext());
        // line 59
        yield "

        ";
        // line 61
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["recategorization", (($__internal_compile_2 = CoreExtension::getAttribute($this->env, $this->source,         // line 63
($context["item"] ?? null), "fields", [], "any", false, false, false, 63)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["recategorization"] ?? null) : null), __("Enable re-categorization tracking", "yagp"),         // line 65
($context["options"] ?? null)], 61, $context, $this->getSourceContext());
        // line 66
        yield "

        ";
        // line 68
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["hide_historical", (($__internal_compile_3 = CoreExtension::getAttribute($this->env, $this->source,         // line 70
($context["item"] ?? null), "fields", [], "any", false, false, false, 70)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["hide_historical"] ?? null) : null), __("Hide historical tab to post-only users", "yagp"),         // line 72
($context["options"] ?? null)], 68, $context, $this->getSourceContext());
        // line 73
        yield "

        ";
        // line 76
        yield "
        ";
        // line 77
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["ticketsolveddate", (($__internal_compile_4 = CoreExtension::getAttribute($this->env, $this->source,         // line 79
($context["item"] ?? null), "fields", [], "any", false, false, false, 79)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["ticketsolveddate"] ?? null) : null), __("Change ticket solved date to last task end time", "yagp"),         // line 81
($context["options"] ?? null)], 77, $context, $this->getSourceContext());
        // line 82
        yield "

        ";
        // line 84
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["autoclose_rejected_tickets", (($__internal_compile_5 = CoreExtension::getAttribute($this->env, $this->source,         // line 86
($context["item"] ?? null), "fields", [], "any", false, false, false, 86)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["autoclose_rejected_tickets"] ?? null) : null), __("Auto-closing of rejected tickets", "yagp"),         // line 88
($context["options"] ?? null)], 84, $context, $this->getSourceContext());
        // line 89
        yield "

        ";
        // line 91
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["solutiontypes", "",         // line 94
($context["solutiontypes"] ?? null), __("Solution types for close tickets automatically", "yagp"), Twig\Extension\CoreExtension::merge(        // line 96
($context["options"] ?? null), ["values" => ($context["used_solutiontypes"] ?? null), "multiple" => true, "size" => 3])], 91, $context, $this->getSourceContext());
        // line 97
        yield "

        <div class=\"hr-text\">
            <i class=\"ti ti-layout-kanban\"></i>
            <span>";
        // line 101
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Related to tickets", "yagp"), "html", null, true);
        yield "</span>
        </div>

        ";
        // line 104
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["private_view", (($__internal_compile_6 = CoreExtension::getAttribute($this->env, $this->source,         // line 106
($context["item"] ?? null), "fields", [], "any", false, false, false, 106)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["private_view"] ?? null) : null), __("Enhance Private task/followup view", "yagp"),         // line 108
($context["options"] ?? null)], 104, $context, $this->getSourceContext());
        // line 109
        yield "

        ";
        // line 112
        yield "
        ";
        // line 113
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["findrequest", (($__internal_compile_7 = CoreExtension::getAttribute($this->env, $this->source,         // line 115
($context["item"] ?? null), "fields", [], "any", false, false, false, 115)) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7["findrequest"] ?? null) : null), __("Replace ticket requester (mailcollector)", "yagp"),         // line 117
($context["options"] ?? null)], 113, $context, $this->getSourceContext());
        // line 118
        yield "

        ";
        // line 120
        if ((($__internal_compile_8 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 120)) && is_array($__internal_compile_8) || $__internal_compile_8 instanceof ArrayAccess ? ($__internal_compile_8["findrequest"] ?? null) : null)) {
            // line 121
            yield "            ";
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["allow_anonymous_requester", (($__internal_compile_9 = CoreExtension::getAttribute($this->env, $this->source,             // line 123
($context["item"] ?? null), "fields", [], "any", false, false, false, 123)) && is_array($__internal_compile_9) || $__internal_compile_9 instanceof ArrayAccess ? ($__internal_compile_9["allow_anonymous_requester"] ?? null) : null), __("Allow anonymous requester", "yagp"),             // line 125
($context["options"] ?? null)], 121, $context, $this->getSourceContext());
            // line 126
            yield "

            ";
            // line 128
            yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["requestlabel", (($__internal_compile_10 = CoreExtension::getAttribute($this->env, $this->source,             // line 130
($context["item"] ?? null), "fields", [], "any", false, false, false, 130)) && is_array($__internal_compile_10) || $__internal_compile_10 instanceof ArrayAccess ? ($__internal_compile_10["requestlabel"] ?? null) : null), __("Tag to search", "yagp"),             // line 132
($context["options"] ?? null)], 128, $context, $this->getSourceContext());
            // line 133
            yield "
        ";
        }
        // line 135
        yield "
        ";
        // line 137
        yield "
        ";
        // line 138
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["change_df_min_val", (($__internal_compile_11 = CoreExtension::getAttribute($this->env, $this->source,         // line 140
($context["item"] ?? null), "fields", [], "any", false, false, false, 140)) && is_array($__internal_compile_11) || $__internal_compile_11 instanceof ArrayAccess ? ($__internal_compile_11["change_df_min_val"] ?? null) : null), __("Change default minimum validation required", "yagp"),         // line 142
($context["options"] ?? null)], 138, $context, $this->getSourceContext());
        // line 143
        yield "

        ";
        // line 145
        if ((($__internal_compile_12 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 145)) && is_array($__internal_compile_12) || $__internal_compile_12 instanceof ArrayAccess ? ($__internal_compile_12["change_df_min_val"] ?? null) : null)) {
            // line 146
            yield "            ";
            $context["possible_values"] = ["0%", 50 => "50%", 100 => "100%"];
            // line 151
            yield "
            ";
            // line 152
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["df_min_validation", (($__internal_compile_13 = CoreExtension::getAttribute($this->env, $this->source,             // line 154
($context["item"] ?? null), "fields", [], "any", false, false, false, 154)) && is_array($__internal_compile_13) || $__internal_compile_13 instanceof ArrayAccess ? ($__internal_compile_13["df_min_validation"] ?? null) : null),             // line 155
($context["possible_values"] ?? null), __("Minimum validation", "yagp"), Twig\Extension\CoreExtension::merge(            // line 157
($context["options"] ?? null), ["width" => "auto"])], 152, $context, $this->getSourceContext());
            // line 158
            yield "
        ";
        }
        // line 160
        yield "
        ";
        // line 162
        yield "
        ";
        // line 163
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["quick_transfer", (($__internal_compile_14 = CoreExtension::getAttribute($this->env, $this->source,         // line 165
($context["item"] ?? null), "fields", [], "any", false, false, false, 165)) && is_array($__internal_compile_14) || $__internal_compile_14 instanceof ArrayAccess ? ($__internal_compile_14["quick_transfer"] ?? null) : null), __("Enable quick transfer for tickets", "yagp"),         // line 167
($context["options"] ?? null)], 163, $context, $this->getSourceContext());
        // line 168
        yield "

        ";
        // line 170
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["autotransfer", (($__internal_compile_15 = CoreExtension::getAttribute($this->env, $this->source,         // line 172
($context["item"] ?? null), "fields", [], "any", false, false, false, 172)) && is_array($__internal_compile_15) || $__internal_compile_15 instanceof ArrayAccess ? ($__internal_compile_15["autotransfer"] ?? null) : null), __("Enable automatic transfer", "yagp"),         // line 174
($context["options"] ?? null)], 170, $context, $this->getSourceContext());
        // line 175
        yield "

        ";
        // line 177
        if ((($__internal_compile_16 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 177)) && is_array($__internal_compile_16) || $__internal_compile_16 instanceof ArrayAccess ? ($__internal_compile_16["autotransfer"] ?? null) : null)) {
            // line 178
            yield "            ";
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", ["Entity", "transfer_entity", (($__internal_compile_17 = CoreExtension::getAttribute($this->env, $this->source,             // line 181
($context["item"] ?? null), "fields", [], "any", false, false, false, 181)) && is_array($__internal_compile_17) || $__internal_compile_17 instanceof ArrayAccess ? ($__internal_compile_17["transfer_entity"] ?? null) : null), __("Transfer destination", "yagp"), Twig\Extension\CoreExtension::merge(            // line 183
($context["options"] ?? null), ["width" => "auto"])], 178, $context, $this->getSourceContext());
            // line 184
            yield "
        ";
        }
        // line 186
        yield "
    </div>
</div>

";
        // line 190
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/form/buttons.html.twig");
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@yagp/config.html.twig";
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
        return array (  247 => 190,  241 => 186,  237 => 184,  235 => 183,  234 => 181,  232 => 178,  230 => 177,  226 => 175,  224 => 174,  223 => 172,  222 => 170,  218 => 168,  216 => 167,  215 => 165,  214 => 163,  211 => 162,  208 => 160,  204 => 158,  202 => 157,  201 => 155,  200 => 154,  199 => 152,  196 => 151,  193 => 146,  191 => 145,  187 => 143,  185 => 142,  184 => 140,  183 => 138,  180 => 137,  177 => 135,  173 => 133,  171 => 132,  170 => 130,  169 => 128,  165 => 126,  163 => 125,  162 => 123,  160 => 121,  158 => 120,  154 => 118,  152 => 117,  151 => 115,  150 => 113,  147 => 112,  143 => 109,  141 => 108,  140 => 106,  139 => 104,  133 => 101,  127 => 97,  125 => 96,  124 => 94,  123 => 91,  119 => 89,  117 => 88,  116 => 86,  115 => 84,  111 => 82,  109 => 81,  108 => 79,  107 => 77,  104 => 76,  100 => 73,  98 => 72,  97 => 70,  96 => 68,  92 => 66,  90 => 65,  89 => 63,  88 => 61,  84 => 59,  82 => 58,  81 => 56,  80 => 54,  76 => 52,  74 => 51,  73 => 49,  72 => 47,  66 => 44,  56 => 37,  53 => 36,  50 => 34,  48 => 33,  45 => 32,  43 => 31,  41 => 30,  38 => 29,);
    }

    public function getSourceContext()
    {
        return new Source("", "@yagp/config.html.twig", "/var/www/html/glpi/marketplace/yagp/templates/config.html.twig");
    }
}
