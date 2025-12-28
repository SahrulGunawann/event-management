<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeStruct extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $encodingType = GoogleBigtableAdminV2TypeStructEncoding::class;
  protected $encodingDataType = '';
  protected $fieldsType = GoogleBigtableAdminV2TypeStructField::class;
  protected $fieldsDataType = 'array';

  
  public function setEncoding(GoogleBigtableAdminV2TypeStructEncoding $encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(GoogleBigtableAdminV2TypeStruct::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeStruct');
