<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3DocumentId extends \Google\Model
{
  protected $gcsManagedDocIdType = GoogleCloudDocumentaiUiv1beta3DocumentIdGCSManagedDocumentId::class;
  protected $gcsManagedDocIdDataType = '';
  protected $revisionRefType = GoogleCloudDocumentaiUiv1beta3RevisionRef::class;
  protected $revisionRefDataType = '';
  protected $unmanagedDocIdType = GoogleCloudDocumentaiUiv1beta3DocumentIdUnmanagedDocumentId::class;
  protected $unmanagedDocIdDataType = '';

  
  public function setGcsManagedDocId(GoogleCloudDocumentaiUiv1beta3DocumentIdGCSManagedDocumentId $gcsManagedDocId)
  {
    $this->gcsManagedDocId = $gcsManagedDocId;
  }
  
  public function getGcsManagedDocId()
  {
    return $this->gcsManagedDocId;
  }
  
  public function setRevisionRef(GoogleCloudDocumentaiUiv1beta3RevisionRef $revisionRef)
  {
    $this->revisionRef = $revisionRef;
  }
  
  public function getRevisionRef()
  {
    return $this->revisionRef;
  }
  
  public function setUnmanagedDocId(GoogleCloudDocumentaiUiv1beta3DocumentIdUnmanagedDocumentId $unmanagedDocId)
  {
    $this->unmanagedDocId = $unmanagedDocId;
  }
  
  public function getUnmanagedDocId()
  {
    return $this->unmanagedDocId;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3DocumentId::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3DocumentId');
