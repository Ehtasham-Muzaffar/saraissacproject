<x-mail::message>
# 📬 New Website Customer Inquiry

You have received a new customer inquiry from your online store.

**From:** {{ $inquiry['name'] }}  
**Email:** {{ $inquiry['email'] }}  
@if(!empty($inquiry['order_number']))
**Order Reference:** {{ $inquiry['order_number'] }}  
@endif
**Received At:** {{ now()->format('M d, Y h:i A') }}  

---

### Message:
<x-mail::panel>
{{ $inquiry['message'] }}
</x-mail::panel>

---

*Tip: You can reply directly to this email to respond back to {{ $inquiry['name'] }} at {{ $inquiry['email'] }}.*

Thanks,<br>
{{ config('app.name', 'Sara & Issac Store') }}
</x-mail::message>
