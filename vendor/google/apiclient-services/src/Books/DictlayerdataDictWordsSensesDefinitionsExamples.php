<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsSensesDefinitionsExamples extends \Google\Model
{
  protected $sourceType = DictlayerdataDictWordsSensesDefinitionsExamplesSource::class;
  protected $sourceDataType = '';
  
  public $text;

  
  public function setSource(DictlayerdataDictWordsSensesDefinitionsExamplesSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(DictlayerdataDictWordsSensesDefinitionsExamples::class, 'Google_Service_Books_DictlayerdataDictWordsSensesDefinitionsExamples');
