<?php


namespace Google\Service\ToolResults;

class PendingGoogleUpdateInsight extends \Google\Model
{
  
  public $nameOfGoogleLibrary;

  
  public function setNameOfGoogleLibrary($nameOfGoogleLibrary)
  {
    $this->nameOfGoogleLibrary = $nameOfGoogleLibrary;
  }
  
  public function getNameOfGoogleLibrary()
  {
    return $this->nameOfGoogleLibrary;
  }
}


class_alias(PendingGoogleUpdateInsight::class, 'Google_Service_ToolResults_PendingGoogleUpdateInsight');
