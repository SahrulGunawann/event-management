<?php


namespace Google\Service\CloudAsset;

class IamPolicyAnalysisResult extends \Google\Collection
{
  protected $collection_key = 'accessControlLists';
  protected $accessControlListsType = GoogleCloudAssetV1AccessControlList::class;
  protected $accessControlListsDataType = 'array';
  
  public $attachedResourceFullName;
  
  public $fullyExplored;
  protected $iamBindingType = Binding::class;
  protected $iamBindingDataType = '';
  protected $identityListType = GoogleCloudAssetV1IdentityList::class;
  protected $identityListDataType = '';

  
  public function setAccessControlLists($accessControlLists)
  {
    $this->accessControlLists = $accessControlLists;
  }
  
  public function getAccessControlLists()
  {
    return $this->accessControlLists;
  }
  
  public function setAttachedResourceFullName($attachedResourceFullName)
  {
    $this->attachedResourceFullName = $attachedResourceFullName;
  }
  
  public function getAttachedResourceFullName()
  {
    return $this->attachedResourceFullName;
  }
  
  public function setFullyExplored($fullyExplored)
  {
    $this->fullyExplored = $fullyExplored;
  }
  
  public function getFullyExplored()
  {
    return $this->fullyExplored;
  }
  
  public function setIamBinding(Binding $iamBinding)
  {
    $this->iamBinding = $iamBinding;
  }
  
  public function getIamBinding()
  {
    return $this->iamBinding;
  }
  
  public function setIdentityList(GoogleCloudAssetV1IdentityList $identityList)
  {
    $this->identityList = $identityList;
  }
  
  public function getIdentityList()
  {
    return $this->identityList;
  }
}


class_alias(IamPolicyAnalysisResult::class, 'Google_Service_CloudAsset_IamPolicyAnalysisResult');
