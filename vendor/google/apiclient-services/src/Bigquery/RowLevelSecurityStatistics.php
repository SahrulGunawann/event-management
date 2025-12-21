<?php


namespace Google\Service\Bigquery;

class RowLevelSecurityStatistics extends \Google\Model
{
  
  public $rowLevelSecurityApplied;

  
  public function setRowLevelSecurityApplied($rowLevelSecurityApplied)
  {
    $this->rowLevelSecurityApplied = $rowLevelSecurityApplied;
  }
  
  public function getRowLevelSecurityApplied()
  {
    return $this->rowLevelSecurityApplied;
  }
}


class_alias(RowLevelSecurityStatistics::class, 'Google_Service_Bigquery_RowLevelSecurityStatistics');
