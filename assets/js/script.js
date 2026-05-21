// assets/js/script.js

class KlasifikasiDaunApp {
  constructor() {
    this.init();
  }

  init() {
    this.setupEventListeners();
    this.setupFileUpload();
    this.setupModals();
    this.checkAPIHealth();
  }

  setupEventListeners() {
    // Global error handler
    window.addEventListener("error", this.handleGlobalError.bind(this));

    // Online/offline detection
    window.addEventListener("online", this.handleOnlineStatus.bind(this));
    window.addEventListener("offline", this.handleOfflineStatus.bind(this));
  }

  setupFileUpload() {
    const fileInputs = document.querySelectorAll('input[type="file"]');

    fileInputs.forEach((input) => {
      const label = input.closest("label");

      // Drag and drop functionality
      if (label) {
        ["dragenter", "dragover", "dragleave", "drop"].forEach((eventName) => {
          label.addEventListener(eventName, this.preventDefaults, false);
        });

        ["dragenter", "dragover"].forEach((eventName) => {
          label.addEventListener(
            eventName,
            () => this.highlightArea(label),
            false
          );
        });

        ["dragleave", "drop"].forEach((eventName) => {
          label.addEventListener(
            eventName,
            () => this.unhighlightArea(label),
            false
          );
        });

        label.addEventListener("drop", (e) => this.handleDrop(e, input), false);
      }

      // File selection
      input.addEventListener("change", (e) => this.handleFileSelect(e));
    });
  }

  setupModals() {
    // Close modal on ESC key
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        this.closeAllModals();
      }
    });
  }

  preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }

  highlightArea(element) {
    element.classList.add("dragover");
  }

  unhighlightArea(element) {
    element.classList.remove("dragover");
  }

  handleDrop(e, input) {
    const dt = e.dataTransfer;
    const files = dt.files;

    if (files.length > 0) {
      input.files = files;
      this.triggerEvent(input, "change");
    }
  }

  handleFileSelect(e) {
    const input = e.target;
    const file = input.files[0];

    if (file) {
      this.validateFile(file).then((isValid) => {
        if (isValid) {
          this.showPreview(file, input);
        } else {
          this.showError(
            "File tidak valid. Silakan pilih file gambar (JPG, PNG, WebP) dengan ukuran maksimal 8MB."
          );
          input.value = "";
        }
      });
    }
  }

  validateFile(file) {
    return new Promise((resolve) => {
      // Check file type
      const validTypes = ["image/jpeg", "image/png", "image/webp"];
      if (!validTypes.includes(file.type)) {
        resolve(false);
        return;
      }

      // Check file size (8MB)
      if (file.size > 8 * 1024 * 1024) {
        resolve(false);
        return;
      }

      // Check image dimensions (optional)
      const img = new Image();
      img.onload = () => {
        if (img.width < 50 || img.height < 50) {
          resolve(false);
        } else {
          resolve(true);
        }
      };
      img.onerror = () => resolve(false);
      img.src = URL.createObjectURL(file);
    });
  }

  showPreview(file, input) {
    const reader = new FileReader();
    const container = input
      .closest("form")
      .querySelector("#imagePreviewContainer");
    const preview = container?.querySelector("#imagePreview");

    if (!container || !preview) return;

    reader.onload = (e) => {
      preview.src = e.target.result;
      container.classList.remove("hidden");

      // Add filename display
      let filenameDisplay = container.querySelector(".filename-display");
      if (!filenameDisplay) {
        filenameDisplay = document.createElement("div");
        filenameDisplay.className =
          "filename-display text-sm text-gray-600 mt-2 text-center";
        container.appendChild(filenameDisplay);
      }
      filenameDisplay.textContent = `File: ${file.name} (${this.formatFileSize(
        file.size
      )})`;
    };

    reader.readAsDataURL(file);
  }

  formatFileSize(bytes) {
    if (bytes === 0) return "0 Bytes";
    const k = 1024;
    const sizes = ["Bytes", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
  }

  triggerEvent(element, eventName) {
    const event = new Event(eventName, { bubbles: true });
    element.dispatchEvent(event);
  }

  async checkAPIHealth() {
    try {
      const response = await fetch(`${window.baseUrl || ""}/api/health.php`);
      const data = await response.json();

      if (data.status === "healthy") {
        this.updateAPIStatus("connected");
      } else {
        this.updateAPIStatus("disconnected");
      }
    } catch (error) {
      this.updateAPIStatus("error");
    }
  }

  updateAPIStatus(status) {
    const statusElement = document.querySelector(".api-status");
    if (!statusElement) return;

    const dot = statusElement.querySelector(".status-dot");
    const text = statusElement.querySelector(".status-text");

    if (dot && text) {
      dot.className = `status-dot w-3 h-3 rounded-full mr-2 ${
        status === "connected"
          ? "bg-green-500"
          : status === "disconnected"
          ? "bg-yellow-500"
          : "bg-red-500"
      }`;

      text.textContent = `Python API: ${
        status === "connected"
          ? "Connected"
          : status === "disconnected"
          ? "Disconnected"
          : "Error"
      }`;
    }
  }

  handleGlobalError(event) {
    console.error("Global error:", event.error);
    this.showError("Terjadi kesalahan tidak terduga. Silakan refresh halaman.");
  }

  handleOnlineStatus() {
    this.showNotification("Koneksi internet tersambung", "success");
    this.checkAPIHealth();
  }

  handleOfflineStatus() {
    this.showNotification("Koneksi internet terputus", "error");
  }

  showNotification(message, type = "info") {
    // Remove existing notification
    const existingNotification = document.querySelector(".global-notification");
    if (existingNotification) {
      existingNotification.remove();
    }

    const notification = document.createElement("div");
    notification.className = `global-notification fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
      type === "success"
        ? "bg-green-500 text-white"
        : type === "error"
        ? "bg-red-500 text-white"
        : "bg-blue-500 text-white"
    }`;

    notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${
                  type === "success"
                    ? "fa-check-circle"
                    : type === "error"
                    ? "fa-exclamation-circle"
                    : "fa-info-circle"
                } mr-2"></i>
                <span>${message}</span>
                <button class="ml-4" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
      if (notification.parentElement) {
        notification.remove();
      }
    }, 5000);
  }

  showError(message) {
    this.showNotification(message, "error");
  }

  closeAllModals() {
    const modals = document.querySelectorAll(".modal");
    modals.forEach((modal) => {
      modal.classList.add("hidden");
    });
  }

  // Utility function for making API calls
  async apiCall(endpoint, data = null, method = "GET") {
    const options = {
      method: method,
      headers: {
        "Content-Type": "application/json",
      },
    };

    if (data && (method === "POST" || method === "PUT")) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(endpoint, options);
      const result = await response.json();

      if (!response.ok) {
        throw new Error(result.error || "API request failed");
      }

      return result;
    } catch (error) {
      console.error("API call failed:", error);
      throw error;
    }
  }
}

// Utility functions
const Utils = {
  // Format date
  formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString("id-ID", {
      year: "numeric",
      month: "long",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  },

  // Debounce function
  debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  },

  // Generate random ID
  generateId() {
    return Math.random().toString(36).substr(2, 9);
  },

  // Copy to clipboard
  async copyToClipboard(text) {
    try {
      await navigator.clipboard.writeText(text);
      return true;
    } catch (err) {
      console.error("Failed to copy text: ", err);
      return false;
    }
  },
};

// Initialize app when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
  window.app = new KlasifikasiDaunApp();

  // Set base URL for API calls
  window.baseUrl =
    document.querySelector('meta[name="base-url"]')?.getAttribute("content") ||
    "";
});

// Export for use in other modules
if (typeof module !== "undefined" && module.exports) {
  module.exports = { KlasifikasiDaunApp, Utils };
}
