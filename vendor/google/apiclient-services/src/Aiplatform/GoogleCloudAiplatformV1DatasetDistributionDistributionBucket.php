<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DatasetDistributionDistributionBucket extends \Google\Model
{
  
  public $count;
  
  public $left;
  
  public $right;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  public function setLeft($left)
  {
    $this->left = $left;
  }
  public function getLeft()
  {
    return $this->left;
  }
  public function setRight($right)
  {
    $this->right = $right;
  }
  public function getRight()
  {
    return $this->right;
  }
}


class_alias(GoogleCloudAiplatformV1DatasetDistributionDistributionBucket::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DatasetDistributionDistributionBucket');
