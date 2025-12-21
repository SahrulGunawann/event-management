<?php


namespace Google\Service\ToolResults;

class ResultsStorage extends \Google\Model
{
  protected $resultsStoragePathType = FileReference::class;
  protected $resultsStoragePathDataType = '';
  protected $xunitXmlFileType = FileReference::class;
  protected $xunitXmlFileDataType = '';

  
  public function setResultsStoragePath(FileReference $resultsStoragePath)
  {
    $this->resultsStoragePath = $resultsStoragePath;
  }
  
  public function getResultsStoragePath()
  {
    return $this->resultsStoragePath;
  }
  
  public function setXunitXmlFile(FileReference $xunitXmlFile)
  {
    $this->xunitXmlFile = $xunitXmlFile;
  }
  
  public function getXunitXmlFile()
  {
    return $this->xunitXmlFile;
  }
}


class_alias(ResultsStorage::class, 'Google_Service_ToolResults_ResultsStorage');
