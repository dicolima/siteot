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

/* buttons.view.html.twig */
class __TwigTemplate_4e0b5f16b59c4281ba06f5526eecae60138baf067b2aa80e7739d8002cb33445 extends \Twig\Template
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
        $context["button_name"] = "View";
        // line 2
        $context["button_image"] = "_sbutton_view";
        // line 3
        $this->loadTemplate("buttons.base.html.twig", "buttons.view.html.twig", 3)->display($context);
    }

    public function getTemplateName()
    {
        return "buttons.view.html.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  41 => 3,  39 => 2,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "buttons.view.html.twig", "C:\\xampp\\htdocs\\templates\\tibiacom\\buttons.view.html.twig");
    }
}
