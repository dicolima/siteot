<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* gallery.form.html.twig */
class __TwigTemplate_a9b4cc0f8f3b59a6d8079a9f11ae622048fb879b950c10bbd999feaf7606e075 extends \Twig\Template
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
        // line 1
        echo "<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\"><tbody><tr>
\t\t<td>
\t\t\t<div class=\"TableContainer\">
\t\t\t\t<div class=\"CaptionContainer\">
\t\t\t\t\t<div class=\"CaptionInnerContainer\">
\t\t\t\t\t\t<span class=\"CaptionEdgeLeftTop\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionEdgeRightTop\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionBorderTop\" style=\"background-image:url(templates/tibiacom/images/global/content/table-headline-border.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionVerticalLeft\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-vertical.gif);\"></span>
\t\t\t\t\t\t<div class=\"Text\">
\t\t\t\t\t\t\t<div style=\"height: 16px;\">";
        // line 11
        if ((($context["action"] ?? null) == "edit")) {
            echo "Edit";
        } else {
            echo "Add";
        }
        echo " image to gallery</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<span class=\"CaptionVerticalRight\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-vertical.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionBorderBottom\" style=\"background-image:url(templates/tibiacom/images/global/content/table-headline-border.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionEdgeLeftBottom\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t\t<span class=\"CaptionEdgeRightBottom\" style=\"background-image:url(templates/tibiacom/images/global/content/box-frame-edge.gif);\"></span>
\t\t\t\t\t</div></div>
\t\t\t\t<table class=\"Table3\" cellpadding=\"0\" cellspacing=\"0\">
\t\t\t\t\t<tbody>
\t\t\t\t\t<tr>
\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t<div class=\"InnerTableContainer\">
\t\t\t\t\t\t\t\t<table style=\"width:100%;\"><tbody><tr><td>
\t\t\t\t\t\t\t\t\t\t\t<div class=\"TableContentContainer\">
\t\t\t\t\t\t\t\t\t\t\t\t<form method=\"post\" action=\"";
        // line 25
        echo twig_escape_filter($this->env, ($context["link"] ?? null), "html", null, true);
        echo "\" style=\"margin: 0;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 26
        if ((($context["action"] ?? null) == "edit")) {
            // line 27
            echo "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"hidden\" name=\"id\" value=\"";
            echo twig_escape_filter($this->env, ($context["id"] ?? null), "html", null, true);
            echo "\" />
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 29
        echo "\t\t\t\t\t\t\t\t\t\t\t\t\t<table class=\"TableContent\" width=\"100%\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr bgcolor=\"#D4C0A1\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td>Comment:</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td><textarea name=\"comment\" maxlength=\"255\" cols=\"50\" rows=\"5\">";
        // line 33
        if ( !(null === ($context["comment"] ?? null))) {
            echo twig_escape_filter($this->env, ($context["comment"] ?? null), "html", null, true);
        }
        echo "</textarea></td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr bgcolor=\"#F1E0C6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td>Image URL:</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td><input name=\"image\" value=\"";
        // line 37
        if ( !(null === ($context["image"] ?? null))) {
            echo twig_escape_filter($this->env, ($context["image"] ?? null), "html", null, true);
        }
        echo "\" size=\"50\" maxlength=\"255\"/></td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td>Author:</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td><input name=\"author\" value=\"";
        // line 41
        if ( !(null === ($context["author"] ?? null))) {
            echo twig_escape_filter($this->env, ($context["author"] ?? null), "html", null, true);
        }
        echo "\" size=\"50\" maxlength=\"50\"/></td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tbody>
\t\t\t\t\t\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</td></tr></tbody>
\t\t\t\t\t\t\t\t</table>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div style=\"padding: 5px; display: flex; justify-content: center;\">
\t\t\t\t\t\t\t\t";
        // line 51
        $context["button_name"] = "Submit";
        // line 52
        echo "\t\t\t\t\t\t\t\t";
        $this->loadTemplate("buttons.base.html.twig", "gallery.form.html.twig", 52)->display($context);
        // line 53
        echo "\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</td>
\t\t\t\t\t</tr>
\t\t\t\t\t</tbody>
\t\t\t\t</table>
\t\t\t</div>
\t\t</td>
\t</tr>
\t</tbody>
</table>
<br/>
";
    }

    public function getTemplateName()
    {
        return "gallery.form.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  126 => 53,  123 => 52,  121 => 51,  106 => 41,  97 => 37,  88 => 33,  82 => 29,  76 => 27,  74 => 26,  70 => 25,  49 => 11,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "gallery.form.html.twig", "C:\\xampp\\htdocs\\system\\templates\\gallery.form.html.twig");
    }
}
