<?php


namespace Google\Service\ServiceConsumerManagement;

class Type extends \Google\Collection
{
  
  public const SYNTAX_SYNTAX_PROTO2 = 'SYNTAX_PROTO2';
  
  public const SYNTAX_SYNTAX_PROTO3 = 'SYNTAX_PROTO3';
  
  public const SYNTAX_SYNTAX_EDITIONS = 'SYNTAX_EDITIONS';
  protected $collection_key = 'options';
  
  public $edition;
  protected $fieldsType = Field::class;
  protected $fieldsDataType = 'array';
  
  public $name;
  
  public $oneofs;
  protected $optionsType = Option::class;
  protected $optionsDataType = 'array';
  protected $sourceContextType = SourceContext::class;
  protected $sourceContextDataType = '';
  
  public $syntax;

  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOneofs($oneofs)
  {
    $this->oneofs = $oneofs;
  }
  
  public function getOneofs()
  {
    return $this->oneofs;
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
}


class_alias(Type::class, 'Google_Service_ServiceConsumerManagement_Type');
