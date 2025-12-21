<?php


namespace Google\Service\Dataproc;

class DiagnoseClusterResults extends \Google\Model
{
  
  public $outputUri;

  
  public function setOutputUri($outputUri)
  {
    $this->outputUri = $outputUri;
  }
  
  public function getOutputUri()
  {
    return $this->outputUri;
  }
}


class_alias(DiagnoseClusterResults::class, 'Google_Service_Dataproc_DiagnoseClusterResults');
