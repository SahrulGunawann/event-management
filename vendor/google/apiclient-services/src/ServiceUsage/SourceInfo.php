<?php


namespace Google\Service\ServiceUsage;

class SourceInfo extends \Google\Collection
{
  protected $collection_key = 'sourceFiles';
  
  public $sourceFiles;

  
  public function setSourceFiles($sourceFiles)
  {
    $this->sourceFiles = $sourceFiles;
  }
  
  public function getSourceFiles()
  {
    return $this->sourceFiles;
  }
}


class_alias(SourceInfo::class, 'Google_Service_ServiceUsage_SourceInfo');
