<?php


namespace Google\Service\Bigquery;

class TableFieldSchemaRangeElementType extends \Google\Model
{
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TableFieldSchemaRangeElementType::class, 'Google_Service_Bigquery_TableFieldSchemaRangeElementType');
