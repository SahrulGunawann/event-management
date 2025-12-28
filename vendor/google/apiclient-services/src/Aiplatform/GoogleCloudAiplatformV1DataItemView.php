<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DataItemView extends \Google\Collection
{
  protected $collection_key = 'annotations';
  protected $annotationsType = GoogleCloudAiplatformV1Annotation::class;
  protected $annotationsDataType = 'array';
  protected $dataItemType = GoogleCloudAiplatformV1DataItem::class;
  protected $dataItemDataType = '';
  
  public $hasTruncatedAnnotations;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setDataItem(GoogleCloudAiplatformV1DataItem $dataItem)
  {
    $this->dataItem = $dataItem;
  }
  
  public function getDataItem()
  {
    return $this->dataItem;
  }
  
  public function setHasTruncatedAnnotations($hasTruncatedAnnotations)
  {
    $this->hasTruncatedAnnotations = $hasTruncatedAnnotations;
  }
  
  public function getHasTruncatedAnnotations()
  {
    return $this->hasTruncatedAnnotations;
  }
}


class_alias(GoogleCloudAiplatformV1DataItemView::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DataItemView');
