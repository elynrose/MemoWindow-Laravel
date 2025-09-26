# 🧪 MemoWindow Testing Guide

## 🚀 Quick Start Testing

Your Laravel server is running at: **http://127.0.0.1:8000**

## 📋 Testing Checklist

### 1. **Voice Recording System** 🎤

**Test URL:** `http://127.0.0.1:8000/record`

**What to test:**
- [ ] Click "Start Recording" button
- [ ] Allow microphone access when prompted
- [ ] Speak for 10-30 seconds
- [ ] Click "Stop Recording" 
- [ ] Preview your recording
- [ ] Fill out memory details (title, description)
- [ ] Save the memory
- [ ] Verify it appears in "My Memories"

**Expected behavior:**
- Microphone permission prompt appears
- Real-time audio visualization shows sound waves
- Recording status updates during recording
- Audio preview plays your recording
- Memory saves successfully with your details

---

### 2. **Public Memory Playback** 🎵

**Test URL:** `http://127.0.0.1:8000/play/{memory_unique_id}`

**How to test:**
1. First create a memory using the recording system
2. Make the memory public (check "Make this memory public" when saving)
3. Copy the unique ID from the memory
4. Visit: `http://127.0.0.1:8000/play/{unique_id}`
5. Or find the "Play" button on the memory in "My Memories"

**What to test:**
- [ ] Public memory loads without login
- [ ] Audio player works (play/pause)
- [ ] QR code generates correctly
- [ ] "Copy Link" button works
- [ ] "Share" button works (if supported by browser)
- [ ] Memory details display correctly
- [ ] Play count increments when played

**Expected behavior:**
- Beautiful gradient background
- Audio waveform image displays
- Audio controls work smoothly
- QR code is scannable
- Social sharing functions work

---

### 3. **Subscription System** 💳

**Test URL:** `http://127.0.0.1:8000/subscriptions`

**What to test:**
- [ ] View subscription plans (Basic, Premium, Pro)
- [ ] See current subscription status
- [ ] Click "Monthly" or "Yearly" buttons
- [ ] Test Stripe checkout flow (use test card: 4242 4242 4242 4242)
- [ ] Complete test payment
- [ ] Verify subscription status updates
- [ ] Test subscription cancellation

**Test Stripe Cards:**
- **Success:** 4242 4242 4242 4242
- **Decline:** 4000 0000 0000 0002
- **3D Secure:** 4000 0025 0000 3155

**Expected behavior:**
- Plans display with correct pricing
- Stripe checkout opens in new window
- Payment processes successfully
- Subscription status updates immediately
- Cancellation works with confirmation

---

### 4. **Navigation & User Flow** 🧭

**Test these URLs:**
- [ ] `http://127.0.0.1:8000/dashboard` - Dashboard
- [ ] `http://127.0.0.1:8000/memories` - My Memories
- [ ] `http://127.0.0.1:8000/subscriptions` - Subscription Plans
- [ ] `http://127.0.0.1:8000/record` - Record Memory

**What to test:**
- [ ] Navigation links work correctly
- [ ] Active page highlighting works
- [ ] User authentication persists
- [ ] Responsive design on mobile/tablet

---

## 🔧 Troubleshooting

### **Microphone Issues:**
- Ensure browser has microphone permissions
- Try Chrome/Firefox for best Web Audio API support
- Check browser console for errors

### **Stripe Issues:**
- Verify Stripe keys are configured in `.env`
- Use test mode (not live mode)
- Check Laravel logs: `tail -f storage/logs/laravel.log`

### **Database Issues:**
- Run migrations: `php artisan migrate`
- Check database connection
- Verify tables exist

### **Audio Issues:**
- Check browser audio codec support
- Try different browsers
- Verify audio file uploads work

---

## 📊 Test Data Creation

### **Create Test User:**
```bash
php artisan tinker
```
```php
$user = \App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password'),
    'firebase_uid' => 'test_firebase_uid_123'
]);
```

### **Create Test Memory:**
```php
$memory = \App\Models\Memory::create([
    'firebase_uid' => 'test_firebase_uid_123',
    'title' => 'Test Memory',
    'unique_id' => 'test_memory_123',
    'is_public' => true,
    'audio_url' => 'https://example.com/test-audio.mp3'
]);
```

---

## 🎯 Success Criteria

### **Voice Recording:**
✅ Microphone access granted  
✅ Real-time visualization works  
✅ Recording saves successfully  
✅ Audio preview plays correctly  

### **Public Playback:**
✅ Memory loads without authentication  
✅ Audio player functions properly  
✅ QR code generates and is scannable  
✅ Social sharing works  

### **Subscription System:**
✅ Plans display correctly  
✅ Stripe checkout opens  
✅ Test payment succeeds  
✅ Subscription status updates  

---

## 🚨 Common Issues & Solutions

### **"Cannot use import statement outside a module"**
- This is the JavaScript build issue we encountered
- The voice recording should still work in the browser
- For production, we'll need to fix the Vite build

### **"404 Not Found" on routes**
- Check if routes are registered: `php artisan route:list`
- Clear route cache: `php artisan route:clear`

### **Database connection errors**
- Check `.env` database configuration
- Ensure MySQL is running
- Run migrations: `php artisan migrate`

---

## 📱 Mobile Testing

Test on mobile devices:
- [ ] Voice recording works on mobile
- [ ] Touch controls respond properly
- [ ] Responsive design adapts
- [ ] Audio playback works on mobile

---

## 🎉 Ready to Test!

Start with the **Voice Recording** feature at:
**http://127.0.0.1:8000/record**

Then test **Public Playback** and **Subscription System**!

Let me know what issues you encounter and I'll help fix them! 🚀

