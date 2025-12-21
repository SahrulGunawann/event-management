<?php


namespace Google\Service\CloudAsset;

class RelatedResources extends \Google\Collection
{
  protected $collection_key = 'relatedResources';
  protected $relatedResourcesType = RelatedResource::class;
  protected $relatedResourcesDataType = 'array';

  
  public function setRelatedResources($relatedResources)
  {
    $this->relatedResources = $relatedResources;
  }
  
  public function getRelatedResources()
  {
    return $this->relatedResources;
  }
}


class_alias(RelatedResources::class, 'Google_Service_CloudAsset_RelatedResources');
