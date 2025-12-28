<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadataEntityQuery extends \Google\Model
{
  
  public $userEntityQuery;

  
  public function setUserEntityQuery($userEntityQuery)
  {
    $this->userEntityQuery = $userEntityQuery;
  }
  
  public function getUserEntityQuery()
  {
    return $this->userEntityQuery;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadataEntityQuery::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3FieldExtractionMetadataEntityQuery');
