<?php


namespace Google\Service\DatabaseMigrationService;

class ConvertConversionWorkspaceRequest extends \Google\Model
{
  
  public $autoCommit;
  
  public $convertFullPath;
  
  public $filter;

  
  public function setAutoCommit($autoCommit)
  {
    $this->autoCommit = $autoCommit;
  }
  
  public function getAutoCommit()
  {
    return $this->autoCommit;
  }
  
  public function setConvertFullPath($convertFullPath)
  {
    $this->convertFullPath = $convertFullPath;
  }
  
  public function getConvertFullPath()
  {
    return $this->convertFullPath;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(ConvertConversionWorkspaceRequest::class, 'Google_Service_DatabaseMigrationService_ConvertConversionWorkspaceRequest');
