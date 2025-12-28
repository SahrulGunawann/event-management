<?php


namespace Google\Service\AndroidPublisher;

class RemoteInAppUpdateData extends \Google\Collection
{
  protected $collection_key = 'remoteAppUpdateDataPerBundle';
  protected $remoteAppUpdateDataPerBundleType = RemoteInAppUpdateDataPerBundle::class;
  protected $remoteAppUpdateDataPerBundleDataType = 'array';

  
  public function setRemoteAppUpdateDataPerBundle($remoteAppUpdateDataPerBundle)
  {
    $this->remoteAppUpdateDataPerBundle = $remoteAppUpdateDataPerBundle;
  }
  
  public function getRemoteAppUpdateDataPerBundle()
  {
    return $this->remoteAppUpdateDataPerBundle;
  }
}


class_alias(RemoteInAppUpdateData::class, 'Google_Service_AndroidPublisher_RemoteInAppUpdateData');
