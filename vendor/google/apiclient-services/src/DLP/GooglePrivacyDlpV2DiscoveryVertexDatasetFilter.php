<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryVertexDatasetFilter extends \Google\Model
{
  protected $collectionType = GooglePrivacyDlpV2VertexDatasetCollection::class;
  protected $collectionDataType = '';
  protected $othersType = GooglePrivacyDlpV2AllOtherResources::class;
  protected $othersDataType = '';
  protected $vertexDatasetResourceReferenceType = GooglePrivacyDlpV2VertexDatasetResourceReference::class;
  protected $vertexDatasetResourceReferenceDataType = '';

  
  public function setCollection(GooglePrivacyDlpV2VertexDatasetCollection $collection)
  {
    $this->collection = $collection;
  }
  
  public function getCollection()
  {
    return $this->collection;
  }
  
  public function setOthers(GooglePrivacyDlpV2AllOtherResources $others)
  {
    $this->others = $others;
  }
  
  public function getOthers()
  {
    return $this->others;
  }
  
  public function setVertexDatasetResourceReference(GooglePrivacyDlpV2VertexDatasetResourceReference $vertexDatasetResourceReference)
  {
    $this->vertexDatasetResourceReference = $vertexDatasetResourceReference;
  }
  
  public function getVertexDatasetResourceReference()
  {
    return $this->vertexDatasetResourceReference;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryVertexDatasetFilter::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryVertexDatasetFilter');
