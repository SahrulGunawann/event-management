<?php


namespace Google\Service\Bigquery;

class JobStatistics5 extends \Google\Model
{
  
  public $copiedLogicalBytes;
  
  public $copiedRows;

  
  public function setCopiedLogicalBytes($copiedLogicalBytes)
  {
    $this->copiedLogicalBytes = $copiedLogicalBytes;
  }
  
  public function getCopiedLogicalBytes()
  {
    return $this->copiedLogicalBytes;
  }
  
  public function setCopiedRows($copiedRows)
  {
    $this->copiedRows = $copiedRows;
  }
  
  public function getCopiedRows()
  {
    return $this->copiedRows;
  }
}


class_alias(JobStatistics5::class, 'Google_Service_Bigquery_JobStatistics5');
