<?php


namespace Google\Service\Bigquery;

class InputDataChange extends \Google\Model
{
  
  public $recordsReadDiffPercentage;

  
  public function setRecordsReadDiffPercentage($recordsReadDiffPercentage)
  {
    $this->recordsReadDiffPercentage = $recordsReadDiffPercentage;
  }
  
  public function getRecordsReadDiffPercentage()
  {
    return $this->recordsReadDiffPercentage;
  }
}


class_alias(InputDataChange::class, 'Google_Service_Bigquery_InputDataChange');
