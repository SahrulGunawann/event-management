<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ConfusionMatrix extends \Google\Collection
{
  protected $collection_key = 'row';
  protected $rowType = GoogleCloudDatalabelingV1beta1Row::class;
  protected $rowDataType = 'array';

  
  public function setRow($row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ConfusionMatrix::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ConfusionMatrix');
