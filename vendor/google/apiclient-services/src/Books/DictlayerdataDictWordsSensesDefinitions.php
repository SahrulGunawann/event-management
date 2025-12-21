<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsSensesDefinitions extends \Google\Collection
{
  protected $collection_key = 'examples';
  
  public $definition;
  protected $examplesType = DictlayerdataDictWordsSensesDefinitionsExamples::class;
  protected $examplesDataType = 'array';

  
  public function setDefinition($definition)
  {
    $this->definition = $definition;
  }
  
  public function getDefinition()
  {
    return $this->definition;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
}


class_alias(DictlayerdataDictWordsSensesDefinitions::class, 'Google_Service_Books_DictlayerdataDictWordsSensesDefinitions');
