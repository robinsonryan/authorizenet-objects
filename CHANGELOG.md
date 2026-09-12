# Changelog

All notable changes to this package are documented here.

## 1.0.0 - unreleased

First release of the first-party fork of
[academe/authorizenet-objects](https://github.com/academe/authorizenet-objects),
whose last release was 0.7.3 in 2019.

### Changed

- Package renamed to `robinsonryan/authorizenet-objects`. The PSR-4 namespace
  `Academe\AuthorizeNet\` is unchanged, so this is a drop-in replacement.
- Requires PHP 8.2+.
- Test suite moved to PHPUnit 11/12, with deprecations, notices and warnings
  treated as failures. Style is enforced by Laravel Pint (PSR-12) in place of
  PHP_CodeSniffer.
- `Request\Collections\PaymentProfiles` no longer wraps its items in a
  `paymentProfile` element. `customerProfileType.paymentProfiles` is a
  repeated element with no wrapper, unlike `ArrayOfLineItem`.
- `Request\Model\PaymentProfile` emits `customerType`, not `type`. The
  `customerPaymentProfileType` schema calls it `customerType`; only the
  separate customer block uses `type`.

### Fixed

PHP 8.1+ deprecations:

- All 53 `jsonSerialize()` methods declare `: mixed`.
- `AbstractCollection` declares return types on `count()`, `getIterator()`,
  `offsetSet()`, `offsetExists()`, `offsetUnset()` and `offsetGet()`.
- `ExtendedAmount`, `LineItem` and `Surcharge` mark their nullable
  `AmountInterface` parameters explicitly.

Customer Information Manager classes, none of which could be used at all:

- `CreateCustomerProfile::__construct()` called a non-existent
  `setCustomerProfile()`, so constructing it always threw
  `BadMethodCallException`. Its `jsonSerialize()` then checked
  `hasCustomerProfile()` against a property named `profile`, so the profile
  would have been dropped from the message.
- `CreateCustomerProfile::setShipToList()` type-hinted an undefined class
  `TBC`, and emitted `shipToList` at the request level rather than inside the
  profile where the schema puts it. The property and setter are removed; they
  could never have been called without a fatal.
- `CreateCustomerPaymentProfile::__construct()` accepted a payment profile
  and discarded it, producing a message with no payment profile in it.
- `Request\Model\Profile::jsonSerialize()` called `$this->Email()`, which does
  not exist, so any profile identified only by email or description threw
  `BadMethodCallException`.
- `Request\Model\PaymentProfile` had no `hasAny()`, so `PaymentProfiles`
  rejected every payment profile pushed into it. It also treated the boolean
  `defaultPaymentProfile` as a model and called `hasAny()` on it.
- `ServerRequest\Payload\CustomerProfile::setPaymentProfiles()` type-hinted an
  undefined `PaymentProfiles` and assigned to a `profile` property this class
  does not have.

Other:

- `Response\Model\TransactionResponse` read `refTransId` from the response and
  assigned it to an undeclared `$refTransId`, while declaring `$refTransID`.
  `getRefTransID()` therefore always returned null, and PHP 8.2 reported a
  dynamic property. The gateway spells this field `refTransID` inside
  `transactionResponse`; requests use `refTransId`.
- `Request\UpdateSplitTenderGroup` extended `AbstractModel` while calling a
  parent constructor that takes a `MerchantAuthentication`; it now extends
  `Request\AbstractRequest`, which is what it was written against.

### Removed

- `.travis.yml`.
- `tests/ServerRequest/Payload/CustomerPaymentTest.php`, an empty placeholder
  containing no PHP.
