<?php


namespace Google\Service\Compute;

class PublicDelegatedPrefixesScopedList extends \Google\Collection
{
  protected $collection_key = 'publicDelegatedPrefixes';
  protected $publicDelegatedPrefixesType = PublicDelegatedPrefix::class;
  protected $publicDelegatedPrefixesDataType = 'array';
  protected $warningType = PublicDelegatedPrefixesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setPublicDelegatedPrefixes($publicDelegatedPrefixes)
  {
    $this->publicDelegatedPrefixes = $publicDelegatedPrefixes;
  }
  
  public function getPublicDelegatedPrefixes()
  {
    return $this->publicDelegatedPrefixes;
  }
  
  public function setWarning(PublicDelegatedPrefixesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(PublicDelegatedPrefixesScopedList::class, 'Google_Service_Compute_PublicDelegatedPrefixesScopedList');
