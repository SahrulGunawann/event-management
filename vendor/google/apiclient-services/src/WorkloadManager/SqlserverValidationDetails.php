<?php


namespace Google\Service\WorkloadManager;

class SqlserverValidationDetails extends \Google\Model
{
  
  public $fields;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(SqlserverValidationDetails::class, 'Google_Service_WorkloadManager_SqlserverValidationDetails');
