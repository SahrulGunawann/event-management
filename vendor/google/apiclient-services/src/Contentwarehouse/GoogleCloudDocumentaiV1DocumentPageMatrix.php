<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageMatrix extends \Google\Model
{
  
  public $cols;
  
  public $data;
  
  public $rows;
  
  public $type;

  
  public function setCols($cols)
  {
    $this->cols = $cols;
  }
  
  public function getCols()
  {
    return $this->cols;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageMatrix::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageMatrix');
