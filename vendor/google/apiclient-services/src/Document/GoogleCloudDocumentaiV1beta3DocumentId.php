<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DocumentId extends \Google\Model
{
  protected $gcsManagedDocIdType = GoogleCloudDocumentaiV1beta3DocumentIdGCSManagedDocumentId::class;
  protected $gcsManagedDocIdDataType = '';
  protected $revisionRefType = GoogleCloudDocumentaiV1beta3RevisionRef::class;
  protected $revisionRefDataType = '';
  protected $unmanagedDocIdType = GoogleCloudDocumentaiV1beta3DocumentIdUnmanagedDocumentId::class;
  protected $unmanagedDocIdDataType = '';

  
  public function setGcsManagedDocId(GoogleCloudDocumentaiV1beta3DocumentIdGCSManagedDocumentId $gcsManagedDocId)
  {
    $this->gcsManagedDocId = $gcsManagedDocId;
  }
  
  public function getGcsManagedDocId()
  {
    return $this->gcsManagedDocId;
  }
  
  public function setRevisionRef(GoogleCloudDocumentaiV1beta3RevisionRef $revisionRef)
  {
    $this->revisionRef = $revisionRef;
  }
  
  public function getRevisionRef()
  {
    return $this->revisionRef;
  }
  
  public function setUnmanagedDocId(GoogleCloudDocumentaiV1beta3DocumentIdUnmanagedDocumentId $unmanagedDocId)
  {
    $this->unmanagedDocId = $unmanagedDocId;
  }
  
  public function getUnmanagedDocId()
  {
    return $this->unmanagedDocId;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DocumentId::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DocumentId');
