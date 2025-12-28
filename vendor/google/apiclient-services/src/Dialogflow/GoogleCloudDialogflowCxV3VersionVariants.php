<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3VersionVariants extends \Google\Collection
{
  protected $collection_key = 'variants';
  protected $variantsType = GoogleCloudDialogflowCxV3VersionVariantsVariant::class;
  protected $variantsDataType = 'array';

  
  public function setVariants($variants)
  {
    $this->variants = $variants;
  }
  
  public function getVariants()
  {
    return $this->variants;
  }
}


class_alias(GoogleCloudDialogflowCxV3VersionVariants::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3VersionVariants');
