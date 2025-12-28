<?php


namespace Google\Service\Bigquery;

class AvroOptions extends \Google\Model
{
  
  public $useAvroLogicalTypes;

  
  public function setUseAvroLogicalTypes($useAvroLogicalTypes)
  {
    $this->useAvroLogicalTypes = $useAvroLogicalTypes;
  }
  
  public function getUseAvroLogicalTypes()
  {
    return $this->useAvroLogicalTypes;
  }
}


class_alias(AvroOptions::class, 'Google_Service_Bigquery_AvroOptions');
