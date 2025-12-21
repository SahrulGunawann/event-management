<?php


namespace Google\Service\PolyService;

class Format extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $formatComplexity;
  protected $formatComplexityType = FormatComplexity::class;
  protected $formatComplexityDataType = '';
  
  public $formatType;
  
  public $resources;
  protected $resourcesType = PolyFile::class;
  protected $resourcesDataType = 'array';
  
  public $root;
  protected $rootType = PolyFile::class;
  protected $rootDataType = '';

  
  public function setFormatComplexity(FormatComplexity $formatComplexity)
  {
    $this->formatComplexity = $formatComplexity;
  }
  
  public function getFormatComplexity()
  {
    return $this->formatComplexity;
  }
  
  public function setFormatType($formatType)
  {
    $this->formatType = $formatType;
  }
  
  public function getFormatType()
  {
    return $this->formatType;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRoot(PolyFile $root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
  }
}


class_alias(Format::class, 'Google_Service_PolyService_Format');
