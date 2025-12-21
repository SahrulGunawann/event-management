<?php


namespace Google\Service\Compute;

class ShieldedInstanceIdentity extends \Google\Model
{
  protected $eccP256EncryptionKeyType = ShieldedInstanceIdentityEntry::class;
  protected $eccP256EncryptionKeyDataType = '';
  protected $eccP256SigningKeyType = ShieldedInstanceIdentityEntry::class;
  protected $eccP256SigningKeyDataType = '';
  protected $encryptionKeyType = ShieldedInstanceIdentityEntry::class;
  protected $encryptionKeyDataType = '';
  
  public $kind;
  protected $signingKeyType = ShieldedInstanceIdentityEntry::class;
  protected $signingKeyDataType = '';

  
  public function setEccP256EncryptionKey(ShieldedInstanceIdentityEntry $eccP256EncryptionKey)
  {
    $this->eccP256EncryptionKey = $eccP256EncryptionKey;
  }
  
  public function getEccP256EncryptionKey()
  {
    return $this->eccP256EncryptionKey;
  }
  
  public function setEccP256SigningKey(ShieldedInstanceIdentityEntry $eccP256SigningKey)
  {
    $this->eccP256SigningKey = $eccP256SigningKey;
  }
  
  public function getEccP256SigningKey()
  {
    return $this->eccP256SigningKey;
  }
  
  public function setEncryptionKey(ShieldedInstanceIdentityEntry $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSigningKey(ShieldedInstanceIdentityEntry $signingKey)
  {
    $this->signingKey = $signingKey;
  }
  
  public function getSigningKey()
  {
    return $this->signingKey;
  }
}


class_alias(ShieldedInstanceIdentity::class, 'Google_Service_Compute_ShieldedInstanceIdentity');
