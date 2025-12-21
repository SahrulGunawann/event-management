<?php


namespace Google\Service\Firestore;

class ExplainOptions extends \Google\Model
{
  
  public $analyze;

  
  public function setAnalyze($analyze)
  {
    $this->analyze = $analyze;
  }
  
  public function getAnalyze()
  {
    return $this->analyze;
  }
}


class_alias(ExplainOptions::class, 'Google_Service_Firestore_ExplainOptions');
