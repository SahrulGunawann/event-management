<?php


namespace Google\Service\DatabaseMigrationService;

class SourceTextFilter extends \Google\Model
{
  
  public $sourceMaxLengthFilter;
  
  public $sourceMinLengthFilter;

  
  public function setSourceMaxLengthFilter($sourceMaxLengthFilter)
  {
    $this->sourceMaxLengthFilter = $sourceMaxLengthFilter;
  }
  
  public function getSourceMaxLengthFilter()
  {
    return $this->sourceMaxLengthFilter;
  }
  
  public function setSourceMinLengthFilter($sourceMinLengthFilter)
  {
    $this->sourceMinLengthFilter = $sourceMinLengthFilter;
  }
  
  public function getSourceMinLengthFilter()
  {
    return $this->sourceMinLengthFilter;
  }
}


class_alias(SourceTextFilter::class, 'Google_Service_DatabaseMigrationService_SourceTextFilter');
