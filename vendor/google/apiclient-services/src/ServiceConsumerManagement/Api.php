<?php


namespace Google\Service\ServiceConsumerManagement;

class Api extends \Google\Collection
{
  
  public const SYNTAX_SYNTAX_PROTO2 = 'SYNTAX_PROTO2';
  
  public const SYNTAX_SYNTAX_PROTO3 = 'SYNTAX_PROTO3';
  
  public const SYNTAX_SYNTAX_EDITIONS = 'SYNTAX_EDITIONS';
  protected $collection_key = 'options';
  
  public $edition;
  protected $methodsType = Method::class;
  protected $methodsDataType = 'array';
  protected $mixinsType = Mixin::class;
  protected $mixinsDataType = 'array';
  
  public $name;
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';
  protected $sourceContextType = SourceContext::class;
  protected $sourceContextDataType = '';
  
  public $syntax;
  
  public $version;

  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setMixins($mixins)
  {
    $this->mixins = $mixins;
  }
  
  public function getMixins()
  {
    return $this->mixins;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setSourceContext(SourceContext $sourceContext)
  {
    $this->sourceContext = $sourceContext;
  }
  
  public function getSourceContext()
  {
    return $this->sourceContext;
  }
  
  public function setSyntax($syntax)
  {
    $this->syntax = $syntax;
  }
  
  public function getSyntax()
  {
    return $this->syntax;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Api::class, 'Google_Service_ServiceConsumerManagement_Api');
