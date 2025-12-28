<?php


namespace Google\Service\Connectors;

class ExtractionRule extends \Google\Model
{
  
  public $extractionRegex;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setExtractionRegex($extractionRegex)
  {
    $this->extractionRegex = $extractionRegex;
  }
  
  public function getExtractionRegex()
  {
    return $this->extractionRegex;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(ExtractionRule::class, 'Google_Service_Connectors_ExtractionRule');
