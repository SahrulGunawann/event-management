<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ConfusionMatrixEntry extends \Google\Model
{
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  
  public $itemCount;

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
  
  public function setItemCount($itemCount)
  {
    $this->itemCount = $itemCount;
  }
  
  public function getItemCount()
  {
    return $this->itemCount;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ConfusionMatrixEntry::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ConfusionMatrixEntry');
