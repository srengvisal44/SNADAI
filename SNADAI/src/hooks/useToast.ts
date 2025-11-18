export const useToast = () => {
  // Implement toast logic
  return {
    show: (msg: string) => alert(msg),
  };
};
