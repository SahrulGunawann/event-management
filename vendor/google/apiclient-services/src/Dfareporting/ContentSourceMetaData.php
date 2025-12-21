<?php


namespace Google\Service\Dfareporting;

class ContentSourceMetaData extends \Google\Collection
{
  protected $collection_key = 'fieldNames';
  
  public $charset;
  
  public $fieldNames;
  
  public $rowNumber;
  
  public $separator;

  
  public function setCharset($charset)
  {
    $this->charset = $charset;
  }
  
  public function getCharset()
  {
    return $this->charset;
  }
  
  public function setFieldNames($fieldNames)
  {
    $this->fieldNames = $fieldNames;
  }
  
  public function getFieldNames()
  {
    return $this->fieldNames;
  }
  
  public function setRowNumber($rowNumber)
  {
    $this->rowNumber = $rowNumber;
  }
  
  public function getRowNumber()
  {
    return $this->rowNumber;
  }
  
  public function setSeparator($separator)
  {
    $this->separator = $separator;
  }
  
  public function getSeparator()
  {
    return $this->separator;
  }
}


class_alias(ContentSourceMetaData::class, 'Google_Service_Dfareporting_ContentSourceMetaData');
