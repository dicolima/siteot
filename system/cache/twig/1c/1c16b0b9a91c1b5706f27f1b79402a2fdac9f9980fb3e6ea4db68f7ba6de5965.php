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

/* admin.pages.html.twig */
class __TwigTemplate_409cb0897651a893e0abed87ae26bf586de6247fab1e0afa3c7437020b5f7a66 extends \Twig\Template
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
        echo "<div class=\"box\">
\t<div class=\"box-header\">
\t\t<h3 class=\"box-title\">Pages:</h3>
\t\t<div class=\"box-tools pull-right\">
\t\t\t<a href=\"?p=pages&action=new\" title=\"New\"><span class=\"btn btn-success\"><i class=\"fa fa-plus-circle\"></i> New</span></a>
\t\t</div>
\t</div>
\t<div class=\"box-body\">
\t\t<div class=\"row\">
\t\t\t<div class=\"col-sm-12\">
\t\t\t\t<table id=\"tb_pages\">
\t\t\t\t\t<thead>
\t\t\t\t\t<tr>
\t\t\t\t\t\t<th>Name</th>
\t\t\t\t\t\t<th>Title</th>
\t\t\t\t\t\t<th>PHP</th>
\t\t\t\t\t\t<th style=\"width: 150px;\">Options</th>
\t\t\t\t\t</tr>
\t\t\t\t\t</thead>
\t\t\t\t\t<tbody>
\t\t\t\t\t";
        // line 21
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["pages"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
            // line 22
            echo "\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t<td>";
            // line 23
            echo twig_get_attribute($this->env, $this->source, $context["page"], "link", [], "any", false, false, false, 23);
            echo "</td>
\t\t\t\t\t\t\t<td><i>";
            // line 24
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["page"], "title", [], "any", false, false, false, 24), "html", null, true);
            echo "</i></td>
\t\t\t\t\t\t\t<td>";
            // line 25
            if (twig_get_attribute($this->env, $this->source, $context["page"], "php", [], "any", false, false, false, 25)) {
                echo "Yes";
            } else {
                echo "No";
            }
            echo "</td>
\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t<a href=\"?p=pages&action=edit&id=";
            // line 27
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["page"], "id", [], "any", false, false, false, 27), "html", null, true);
            echo "\" class=\"ico\" title=\"Edit\"><span
\t\t\t\t\t\t\t\t\t\t\tclass=\"btn btn-success btn-sm edit\"><i
\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fa fa-edit\"></i></span></a>
\t\t\t\t\t\t\t\t<a href=\"?p=pages&action=delete&id=";
            // line 30
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["page"], "id", [], "any", false, false, false, 30), "html", null, true);
            echo "\" class=\"ico\"
\t\t\t\t\t\t\t\t   onclick=\"return confirm('Are you sure?');\" title=\"Delete\"><span
\t\t\t\t\t\t\t\t\t\t\tclass=\"btn btn-danger btn-sm delete\"><i
\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fa fa-trash\"></i></span></a>
\t\t\t\t\t\t\t\t<a href=\"?p=pages&action=hide&id=";
            // line 34
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["page"], "id", [], "any", false, false, false, 34), "html", null, true);
            echo "\" class=\"ico\"
\t\t\t\t\t\t\t\t   title=\"";
            // line 35
            if ((twig_get_attribute($this->env, $this->source, $context["page"], "hidden", [], "any", false, false, false, 35) != 1)) {
                echo "Hide";
            } else {
                echo "Show";
            }
            echo "\">
\t\t\t\t\t\t\t\t\t";
            // line 36
            if ((twig_get_attribute($this->env, $this->source, $context["page"], "hidden", [], "any", false, false, false, 36) != 1)) {
                // line 37
                echo "\t\t\t\t\t\t\t\t\t\t<span class=\"btn btn-primary btn-sm\"><i
\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fa fa-eye\"></i></span>
\t\t\t\t\t\t\t\t\t";
            } else {
                // line 40
                echo "\t\t\t\t\t\t\t\t\t\t<span class=\"btn btn-default btn-sm\"><i
\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fa fa-eye-slash\"></i></span>
\t\t\t\t\t\t\t\t\t";
            }
            // line 43
            echo "\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t</tr>
\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['page'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        echo "\t\t\t\t\t</tbody>
\t\t\t\t</table>
\t\t\t</div>
\t\t</div>
\t</div>
</div>
<script>
\t\$(function () {
\t\t\$('#tb_pages').DataTable()
\t})
</script>
";
    }

    public function getTemplateName()
    {
        return "admin.pages.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  129 => 47,  120 => 43,  115 => 40,  110 => 37,  108 => 36,  100 => 35,  96 => 34,  89 => 30,  83 => 27,  74 => 25,  70 => 24,  66 => 23,  63 => 22,  59 => 21,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "admin.pages.html.twig", "C:\\xampp\\htdocs\\system\\templates\\admin.pages.html.twig");
    }
}
